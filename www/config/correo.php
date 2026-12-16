<?php
 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
 
require_once __DIR__ . '/../vendor/autoload.php';
 
function enviarCorreo($destinatario, $codigo)
{
    $mail = new PHPMailer(true);
 
    try {
        $mail->isSMTP();
 
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
 
        $mail->Username = getenv('SMTP_USER');
        $mail->Password = getenv('SMTP_PASSWORD');
 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
 
        $mail->setFrom(
            getenv('SMTP_USER'),
            'Sistema SIGI'
        );
 
        $mail->addAddress($destinatario);
 
        $mail->isHTML(true);
 
        $mail->Subject = 'Recuperar contraseña SIGI';
 
        $mail->Body = "
            <h2>Recuperación de contraseña</h2>
            <p>Tu código de recuperación es:</p>
            <h1>$codigo</h1>
        ";
 
        $mail->send();
 
        return true;
 
    } catch (Exception $e) {
        error_log($mail->ErrorInfo);
        return false;
    }
}
Importante: Configura SMTP_USER con el Gmail remitente y SMTP_PASSWORD con la contraseña de aplicación como variables de entorno del servidor. No escribas esas credenciales directamente en el código ni las subas a GitHub.

✅ PASO 4. Revisar la recuperación de contraseña
En tu controlador PHP debes llamar a la función:



require_once __DIR__ . '/../config/correo.php';
 
$codigo = random_int(100000, 999999);
 
if (enviarCorreo($correo, $codigo)) {
    echo "Código enviado correctamente";
} else {
    echo "Error al enviar el código";
}
 