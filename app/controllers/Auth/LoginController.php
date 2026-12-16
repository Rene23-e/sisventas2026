<?php

namespace App\Controllers\Auth;

require_once __DIR__ . '/../../../vendor/autoload.php';

use Core\Controller;
use App\Models\Admin\Usuarios;
use App\Utils\Mailer;
use App\Utils\TwilioSmsSender;
use PDO;

class LoginController extends Controller
{
    protected $objUsuarios;

    public function __construct()
    {
        parent::__construct();
        $this->objUsuarios = new Usuarios();
    }
    /* Formulario */
    public function index()
    {
        $datosSistema = [
            'logo' => '',
            'favicon' => '',
            'color_correo' => '#062758'
        ];
        $this->view('auth/login', [
            'datosSistema' => $datosSistema,
            'pageTitle' => 'Iniciar Sesión',
            'module'    => 'auth'
        ]);
    }

    /* POST credenciales */
    public function acceder()
    {

        $correo  = $_POST['correo'] ?? '';
        $pass = $_POST['password'] ?? '';

        $db = (new \Core\Model())->getDB();

        $sql = "SELECT * FROM usuarios WHERE email = :correo AND activo = 1 LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);



        if ($user && password_verify($pass, $user['password_hash'])) {
            //guardamos el registro de session
            $llave = bin2hex(random_bytes(5));
            $token = password_hash($llave, PASSWORD_DEFAULT);

            $sql = "INSERT INTO sesiones (usuario_id, token, ip_address, user_agent, fecha_expiracion) VALUES (?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$user['id'], $llave, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'], date('Y-m-d H:i:s', strtotime('+4 hour'))]);

            $user['id_session'] = $db->lastInsertId();
            $user['token'] = $token;

            \Core\Auth::login($user);               // ← guarda sigi_user_id y sigi_user_name

            // --- CARGAR PERMISOS DEL USUARIO Y SETEAR MODULO/ROL ACTIVO ---
            $sql = "SELECT rol_id
                FROM usuarios
                WHERE id = ? ORDER BY rol_id DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute([$user['id']]);
            $_SESSION['permisos_usuario'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($user['rol_id'] == 1) {
                header('Location: ' . BASE_URL . '/admin');  // ← redirige a dashboard
            }elseif ($user['rol_id'] == 2) {
                header('Location: ' . BASE_URL . '/tienda');  // ← redirige a dashboard
            }
            
            exit;                                   // ← imprescindible
        }

        header('Location: ' . BASE_URL . '/login?error=1');
        exit;
    }
    public function salir()
    {
        \Core\Auth::logout();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }



    public function recuperar()
    {
        $datosSistema = $this->datosSistemaPorDefecto();
        $channel = ($_SESSION['recovery_channel'] ?? 'email') === 'sms' ? 'sms' : 'email';
        $contact = $_SESSION['recovery_contact'] ?? '';
        $this->view('auth/recuperar', [
            'datosSistema' => $datosSistema,
            'pageTitle' => 'Recuperar contraseña',
            'recoveryChannel' => $channel,
            'recoveryContact' => is_string($contact) ? $contact : '',
            'codePending' => !empty($_SESSION['recovery_code_pending'])
        ]);
    }

    public function resetPassword()
    {
        if (!\Core\Auth::user() || !\Core\Auth::validarSesion()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $idUser = filter_var(
            base64_decode($_GET['data'] ?? '', true),
            FILTER_VALIDATE_INT
        );
        if (!$idUser || $idUser !== (int) $_SESSION['user_id']) {
            http_response_code(403);
            exit('No autorizado.');
        }

        $user = $this->objUsuarios->ver($idUser);
        if (!$user || (int) $user['activo'] !== 1) {
            $_SESSION['flash_error'] = 'No se encontró una cuenta activa.';
            header('Location: ' . $this->urlRetorno());
            exit;
        }

        $token = $this->crearTokenRecuperacion();
        if (!$this->objUsuarios->guardarTokenRecuperacion($idUser, $token)) {
            throw new \RuntimeException('No se pudo guardar el token de recuperación.');
        }

        try {
            $result = $this->enviarCorreoConToken($user, $token);
        } catch (\RuntimeException $exception) {
            $this->objUsuarios->invalidarTokenRecuperacion($token);
            error_log('Configuración SMTP incompleta: ' . $exception->getMessage());
            $_SESSION['flash_error'] = 'El envío de correo no está configurado. Contacta al administrador.';
            header('Location: ' . $this->urlRetorno());
            exit;
        }
        if (!$result['ok']) {
            $this->objUsuarios->invalidarTokenRecuperacion($token);
            error_log('No se pudo enviar correo de recuperación: ' . ($result['error'] ?? 'Error SMTP desconocido.'));
            $_SESSION['flash_error'] = 'No se pudo enviar el correo. Inténtalo más tarde.';
        } else {
            $_SESSION['flash_success'] = 'Recibirás un correo con instrucciones para restablecer tu contraseña.';
        }
        header('Location: ' . $this->urlRetorno());
        exit;
    }

    public function enviarRecuperacion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $channelValue = $_POST['channel'] ?? 'email';
        $channel = is_string($channelValue) ? $channelValue : '';
        $contactValue = $_POST['contact'] ?? $_POST['email'] ?? '';
        $contact = is_string($contactValue) ? trim($contactValue) : '';
        if (!in_array($channel, ['email', 'sms'], true)) {
            $_SESSION['recovery_channel'] = 'email';
            $_SESSION['recovery_contact'] = $contact;
            $_SESSION['flash_error'] = 'Selecciona un medio de recuperación válido.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $_SESSION['recovery_channel'] = $channel;
        $_SESSION['recovery_contact'] = $contact;
        if ($channel === 'email') {
            if (!filter_var($contact, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash_error'] = 'Ingresa un correo electrónico válido.';
                header('Location: ' . BASE_URL . '/recuperar');
                exit;
            }
            $phone = null;
        } elseif ($channel === 'sms') {
            $phone = $this->normalizarTelefonoPeru($contact);
            if ($phone === null) {
                $_SESSION['flash_error'] = 'Ingresa un celular peruano válido con 9 dígitos o el prefijo +51.';
                header('Location: ' . BASE_URL . '/recuperar');
                exit;
            }
        }

        try {
            if ($channel === 'email') {
                Mailer::assertConfigured();
            } else {
                TwilioSmsSender::assertConfigured();
            }
        } catch (\RuntimeException $exception) {
            error_log('Canal de recuperación no configurado (' . $channel . '): ' . $exception->getMessage());
            $_SESSION['flash_error'] = $channel === 'sms'
                ? 'El SMS no está listo. Configura Twilio antes de solicitar el código.'
                : 'El correo no está listo. Configura SMTP antes de solicitar el código.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (!empty($_SESSION['recovery_last_sent']) && time() - (int) $_SESSION['recovery_last_sent'] < 60) {
            $_SESSION['recovery_code_pending'] = true;
            $_SESSION['flash_success'] = 'Si existe una cuenta activa con ese dato, recibirás un código por el medio seleccionado.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }
        $_SESSION['recovery_last_sent'] = time();
        $_SESSION['recovery_code_pending'] = false;
        unset($_SESSION['recovery_code']);

        $user = $channel === 'email'
            ? $this->objUsuarios->buscarActivoPorCorreo($contact)
            : $this->objUsuarios->buscarActivoPorTelefono($phone);

        if ($user) {
            $code = (string) random_int(100000, 999999);
            try {
                if ($channel === 'email') {
                    $result = $this->enviarCorreoConCodigo($user, $code);
                } else {
                    $result = TwilioSmsSender::send(
                        $phone,
                        'SIGI: tu código para recuperar la contraseña es ' . $code
                            . '. Vence en 10 minutos. No lo compartas.'
                    );
                }

                if (!$result['ok']) {
                    error_log('No se pudo enviar recuperación por ' . $channel . ': ' . ($result['error'] ?? 'Error desconocido.'));
                    $_SESSION['flash_error'] = $channel === 'sms'
                        ? 'No se pudo enviar el SMS. Verifica la configuración de Twilio e inténtalo más tarde.'
                        : 'No se pudo enviar el correo. Inténtalo más tarde.';
                    $_SESSION['recovery_code_pending'] = false;
                    header('Location: ' . BASE_URL . '/recuperar');
                    exit;
                }
            } catch (\RuntimeException $exception) {
                error_log('Error de configuración de recuperación por ' . $channel . ': ' . $exception->getMessage());
                $_SESSION['flash_error'] = $channel === 'sms'
                    ? 'No se pudo preparar el SMS. Verifica la configuración de Twilio.'
                    : 'El envío de correo no está configurado. Contacta al administrador.';
                $_SESSION['recovery_code_pending'] = false;
                header('Location: ' . BASE_URL . '/recuperar');
                exit;
            }

            $_SESSION['recovery_code'] = [
                'user_id' => (int) $user['id'],
                'hash' => password_hash($code, PASSWORD_DEFAULT),
                'expires_at' => time() + 600,
                'attempts' => 0
            ];
        }

        $_SESSION['recovery_code_pending'] = true;
        $_SESSION['flash_success'] = 'Si existe una cuenta activa con ese dato, recibirás un código por el medio seleccionado.';
        header('Location: ' . BASE_URL . '/recuperar');
        exit;
    }

    public function restablecer()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verificarCodigoRecuperacion();
        }

        $token = trim($_GET['token'] ?? '');
        if (!$this->tokenRecuperacionVigente($token) || !$this->objUsuarios->buscarPorTokenRecuperacion($token)) {
            $_SESSION['flash_error'] = 'El enlace de recuperación no es válido, venció o ya fue utilizado.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $this->view('auth/restablecer', [
            'datosSistema' => $this->datosSistemaPorDefecto(),
            'token' => $token,
            'pageTitle' => 'Nueva contraseña'
        ]);
    }

    private function verificarCodigoRecuperacion(): void
    {
        $code = trim($_POST['code'] ?? '');
        $request = $_SESSION['recovery_code'] ?? null;

        if (
            !is_array($request) ||
            empty($request['user_id']) ||
            empty($request['hash']) ||
            empty($request['expires_at']) ||
            (int) $request['expires_at'] < time() ||
            (int) ($request['attempts'] ?? 0) >= 5
        ) {
            unset($_SESSION['recovery_code']);
            $_SESSION['recovery_code_pending'] = false;
            $_SESSION['flash_error'] = 'El código venció o ya no es válido. Solicita uno nuevo.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (!preg_match('/^\d{6}$/', $code) || !password_verify($code, $request['hash'])) {
            $request['attempts'] = (int) $request['attempts'] + 1;
            if ($request['attempts'] >= 5) {
                unset($_SESSION['recovery_code']);
                $_SESSION['recovery_code_pending'] = false;
                $_SESSION['flash_error'] = 'Se agotaron los intentos. Solicita un código nuevo.';
            } else {
                $_SESSION['recovery_code'] = $request;
                $_SESSION['recovery_code_pending'] = true;
                $_SESSION['flash_error'] = 'El código ingresado no es válido.';
            }
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $user = $this->objUsuarios->ver((int) $request['user_id']);
        if (!$user || (int) $user['activo'] !== 1) {
            unset($_SESSION['recovery_code']);
            $_SESSION['recovery_code_pending'] = false;
            $_SESSION['flash_error'] = 'No se pudo verificar el código. Solicita uno nuevo.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $token = $this->crearTokenRecuperacion();
        if (!$this->objUsuarios->guardarTokenRecuperacion((int) $user['id'], $token)) {
            throw new \RuntimeException('No se pudo crear el token después de verificar el código.');
        }

        unset($_SESSION['recovery_code']);
        $_SESSION['recovery_code_pending'] = false;
        unset($_SESSION['recovery_contact'], $_SESSION['recovery_channel']);
        header('Location: ' . BASE_URL . '/restablecer?token=' . rawurlencode($token));
        exit;
    }

    public function guardarNuevaPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $token = trim($_POST['token'] ?? '');
        $pass1 = $_POST['password'] ?? '';
        $pass2 = $_POST['password_confirm'] ?? '';
        if (!$this->tokenRecuperacionVigente($token) || $pass1 === '' || $pass1 !== $pass2) {
            $_SESSION['flash_error'] = 'Revise la contraseña y la confirmación.';
            header('Location: ' . BASE_URL . '/restablecer?token=' . rawurlencode($token));
            exit;
        }
        if (strlen($pass1) < 8) {
            $_SESSION['flash_error'] = 'La contraseña debe tener al menos 8 caracteres.';
            header('Location: ' . BASE_URL . '/restablecer?token=' . rawurlencode($token));
            exit;
        }
        if (!preg_match('/[A-Z]/', $pass1) || !preg_match('/[0-9]/', $pass1) || !preg_match('/[\W]/', $pass1)) {
            $_SESSION['flash_error'] = 'La contraseña debe tener una Mayúscula, un Número y un Símbolo.';
            header('Location: ' . BASE_URL . '/restablecer?token=' . rawurlencode($token));
            exit;
        }

        $user = $this->objUsuarios->buscarPorTokenRecuperacion($token);
        if (!$user) {
            $_SESSION['flash_error'] = 'El enlace de recuperación no es válido, venció o ya fue utilizado.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        if (!$this->objUsuarios->actualizarPasswordConToken($token, $hash)) {
            throw new \RuntimeException('No se pudo actualizar la contraseña.');
        }

        $_SESSION['flash_success'] = 'Contraseña actualizada. Ahora puedes iniciar sesión.';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    private function datosSistemaPorDefecto(): array
    {
        return [
            'logo' => '',
            'favicon' => '',
            'color_correo' => '#062758',
            'nombre_corto' => 'SIGI'
        ];
    }

    private function enviarCorreoConToken(array $user, string $token): array
    {
        $resetUrl = $this->crearUrlRestablecimiento($token);
        $name = trim($user['nombre'] . ' ' . $user['apellidos']);
        $html = '<p>Hola ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ', recibimos una solicitud para restablecer tu contraseña.</p>'
            . '<p>Este enlace vence en una hora y solo puede utilizarse una vez:</p>'
            . '<p><a href="' . htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8') . '">Restablecer contraseña</a></p>'
            . '<p>Si no solicitaste este cambio, ignora este mensaje.</p>';
        $alt = "Restablece tu contraseña en una hora: {$resetUrl}\n\nSi no solicitaste este cambio, ignora este mensaje.";

        return Mailer::send($user['email'], $name, 'Restablecer contraseña', $html, $alt);
    }

    private function enviarCorreoConCodigo(array $user, string $code): array
    {
        $name = trim($user['nombre'] . ' ' . $user['apellidos']);
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $html = '<p>Hola ' . $safeName . ', recibimos una solicitud para recuperar tu contraseña.</p>'
            . '<p>Tu código de verificación vence en 10 minutos:</p>'
            . '<p style="font-size:24px;font-weight:bold;letter-spacing:4px">' . $code . '</p>'
            . '<p>No compartas este código. Si no solicitaste el cambio, ignora este mensaje.</p>';
        $alt = "Tu código para recuperar la contraseña es {$code}. Vence en 10 minutos. No lo compartas.";

        return Mailer::send($user['email'], $name, 'Código para recuperar contraseña', $html, $alt);
    }

    private function crearUrlRestablecimiento(string $token, bool $requiereAccesoDesdeCelular = false): string
    {
        return $this->baseUrlRecuperacion($requiereAccesoDesdeCelular)
            . '/restablecer?token=' . rawurlencode($token);
    }

    private function baseUrlRecuperacion(bool $requiereAccesoDesdeCelular = false): string
    {
        static $dotenvLoaded = false;
        if (!$dotenvLoaded) {
            \Dotenv\Dotenv::createImmutable(dirname(__DIR__, 3))->safeLoad();
            $dotenvLoaded = true;
        }

        $baseUrl = getenv('RECOVERY_BASE_URL');
        if ($baseUrl === false || $baseUrl === '') {
            $baseUrl = $_ENV['RECOVERY_BASE_URL'] ?? $_SERVER['RECOVERY_BASE_URL'] ?? BASE_URL;
        }
        $baseUrl = rtrim($baseUrl, '/');
        if (!filter_var($baseUrl, FILTER_VALIDATE_URL) || !in_array(parse_url($baseUrl, PHP_URL_SCHEME), ['http', 'https'], true)) {
            throw new \RuntimeException('RECOVERY_BASE_URL debe ser una URL HTTP o HTTPS válida.');
        }

        $host = strtolower((string) parse_url($baseUrl, PHP_URL_HOST));
        if ($requiereAccesoDesdeCelular && in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            throw new \RuntimeException('RECOVERY_BASE_URL debe ser accesible desde el celular; localhost no funciona en el teléfono.');
        }

        return $baseUrl;
    }

    private function normalizarTelefonoPeru(string $telefono): ?string
    {
        $digits = preg_replace('/\D+/', '', $telefono);
        if (!is_string($digits)) {
            return null;
        }
        if (strpos($digits, '0051') === 0) {
            $digits = substr($digits, 4);
        } elseif (strpos($digits, '51') === 0 && strlen($digits) > 9) {
            $digits = substr($digits, 2);
        }
        if (strlen($digits) === 10 && $digits[0] === '0') {
            $digits = substr($digits, 1);
        }

        return preg_match('/^9\d{8}$/', $digits) ? '+51' . $digits : null;
    }

    private function urlRetorno(): string
    {
        $back = parse_url($_GET['back'] ?? '', PHP_URL_PATH);
        if (!is_string($back) || $back === '' || $back[0] !== '/' || strpos($back, '//') === 0) {
            return BASE_URL . '/admin';
        }

        return BASE_URL . $back;
    }

    private function crearTokenRecuperacion(): string
    {
        $issuedAt = base_convert((string) time(), 10, 36);
        $random = rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '=');
        return $issuedAt . '-' . $random;
    }

    private function tokenRecuperacionVigente(string $token): bool
    {
        if (!preg_match('/^([0-9a-z]{6,8})-([A-Za-z0-9_-]{22})$/', $token, $matches)) {
            return false;
        }

        $issuedAt = (int) base_convert($matches[1], 36, 10);
        return $issuedAt <= time() && time() - $issuedAt <= 3600;
    }
}
