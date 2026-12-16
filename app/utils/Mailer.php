<?php

// app/utils/Mailer.php
namespace App\Utils;

use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;

class Mailer
{
    public static function assertConfigured(): void
    {
        self::configuration();
    }

    public static function send(string $toEmail, string $toName, string $subject, string $html, string $alt = ''): array
    {
        $configuration = self::configuration();
        $host = $configuration['host'];
        $username = $configuration['username'];
        $password = $configuration['password'];
        $fromEmail = $configuration['fromEmail'];
        $fromName = $configuration['fromName'];
        $port = $configuration['port'];
        $encryption = $configuration['encryption'];

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $username;
            $mail->Password   = $password;
            $mail->Port       = $port;
            $mail->SMTPSecure = $encryption === 'ssl'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($fromEmail, $fromName);
            $mail->Sender   = $fromEmail;
            $mail->addAddress($toEmail, $toName);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body    = $html;
            $mail->AltBody = $alt ?: strip_tags($html);

            $ok = $mail->send();
            $mid = $mail->getLastMessageID();
            return ['ok' => $ok, 'error' => $ok ? null : $mail->ErrorInfo, 'mid' => $mid];
        } catch (\PHPMailer\PHPMailer\Exception $exception) {
            return ['ok' => false, 'error' => $mail->ErrorInfo ?: $exception->getMessage()];
        }
    }

    private static function configuration(): array
    {
        static $dotenvLoaded = false;
        if (!$dotenvLoaded) {
            \Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2))->safeLoad();
            $dotenvLoaded = true;
        }

        $host = self::environmentValue('SMTP_HOST');
        $username = self::environmentValue('SMTP_USERNAME');
        $password = self::environmentValue('SMTP_PASSWORD');
        $fromEmail = self::environmentValue('SMTP_FROM_EMAIL', $username);
        $fromName = self::environmentValue('SMTP_FROM_NAME', 'SIGI');
        $port = filter_var(self::environmentValue('SMTP_PORT', '587'), FILTER_VALIDATE_INT);
        $encryption = strtolower(self::environmentValue('SMTP_ENCRYPTION', 'tls'));

        if (!$host || !$username || !$password || !$fromEmail) {
            throw new RuntimeException('Falta configurar SMTP_HOST, SMTP_USERNAME, SMTP_PASSWORD y SMTP_FROM_EMAIL.');
        }
        if ($port === false || $port < 1 || $port > 65535) {
            throw new RuntimeException('SMTP_PORT debe ser un puerto válido entre 1 y 65535.');
        }
        if (!in_array($encryption, ['tls', 'ssl'], true)) {
            throw new RuntimeException('SMTP_ENCRYPTION debe ser tls o ssl.');
        }

        return [
            'host' => $host,
            'username' => $username,
            'password' => $password,
            'fromEmail' => $fromEmail,
            'fromName' => $fromName,
            'port' => $port,
            'encryption' => $encryption
        ];
    }

    private static function environmentValue(string $name, ?string $default = null): ?string
    {
        $value = getenv($name);
        if ($value !== false && $value !== '') {
            return $value;
        }

        $value = $_ENV[$name] ?? $_SERVER[$name] ?? null;
        return is_string($value) && $value !== '' ? $value : $default;
    }
}
