<?php

namespace App\Controllers\Tienda;

use App\Models\Admin\Usuarios;
use Core\Controller;

class PerfilController extends Controller
{
    public function index()
    {
        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$userId) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $usuario = (new Usuarios())->ver($userId);
        if (!$usuario) {
            http_response_code(404);
        }

        if (empty($_SESSION['perfil_csrf_token'])) {
            $_SESSION['perfil_csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('tienda/perfil', [
            'module' => 'tienda',
            'isTienda' => true,
            'pageTitle' => 'Mi perfil',
            'usuario' => $usuario,
            'csrfToken' => $_SESSION['perfil_csrf_token']
        ]);
    }

    public function cambiarPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/perfil');
            exit;
        }

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (
            !is_string($csrfToken) ||
            empty($_SESSION['perfil_csrf_token']) ||
            !hash_equals($_SESSION['perfil_csrf_token'], $csrfToken)
        ) {
            $_SESSION['flash_error'] = 'La solicitud expiró. Inténtalo nuevamente.';
            header('Location: ' . BASE_URL . '/perfil');
            exit;
        }

        $currentPassword = $_POST['current_password'] ?? null;
        $newPassword = $_POST['new_password'] ?? null;
        $passwordConfirm = $_POST['password_confirm'] ?? null;
        if (
            !is_string($currentPassword) ||
            !is_string($newPassword) ||
            !is_string($passwordConfirm) ||
            $currentPassword === '' ||
            $newPassword === '' ||
            $newPassword !== $passwordConfirm
        ) {
            $_SESSION['flash_error'] = 'Completa los campos y confirma correctamente la nueva contraseña.';
            header('Location: ' . BASE_URL . '/perfil');
            exit;
        }

        if (strlen($newPassword) < 8) {
            $_SESSION['flash_error'] = 'La contraseña debe tener al menos 8 caracteres.';
            header('Location: ' . BASE_URL . '/perfil');
            exit;
        }
        if (
            !preg_match('/[A-Z]/', $newPassword) ||
            !preg_match('/[0-9]/', $newPassword) ||
            !preg_match('/[\W]/', $newPassword)
        ) {
            $_SESSION['flash_error'] = 'La contraseña debe tener una mayúscula, un número y un símbolo.';
            header('Location: ' . BASE_URL . '/perfil');
            exit;
        }

        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$userId) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $usuarios = new Usuarios();
        $usuario = $usuarios->ver($userId);
        if (!$usuario || !password_verify($currentPassword, $usuario['password_hash'])) {
            $_SESSION['flash_error'] = 'La contraseña actual es incorrecta.';
            header('Location: ' . BASE_URL . '/perfil');
            exit;
        }

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        if (!$usuarios->actualizarPassword($userId, $passwordHash)) {
            $_SESSION['flash_error'] = 'No se pudo actualizar la contraseña. Inténtalo nuevamente.';
            header('Location: ' . BASE_URL . '/perfil');
            exit;
        }

        unset($_SESSION['perfil_csrf_token']);
        $_SESSION['flash_success'] = 'Tu contraseña se actualizó correctamente.';
        header('Location: ' . BASE_URL . '/perfil');
        exit;
    }
}
