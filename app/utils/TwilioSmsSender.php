<?php

namespace App\Utils;

use RuntimeException;

class TwilioSmsSender
{
    public static function assertConfigured(): void
    {
        self::configuration();
    }

    public static function send(string $to, string $message): array
    {
        $configuration = self::configuration();
        $accountSid = $configuration['accountSid'];
        $authToken = $configuration['authToken'];
        $fromNumber = $configuration['fromNumber'];

        if (!preg_match('/^\+[1-9]\d{7,14}$/', $to)) {
            throw new RuntimeException('El número de destino debe estar en formato internacional E.164.');
        }

        $endpoint = 'https://api.twilio.com/2010-04-01/Accounts/' . rawurlencode($accountSid) . '/Messages.json';
        $curl = curl_init($endpoint);
        if ($curl === false) {
            throw new RuntimeException('No se pudo iniciar la conexión con Twilio.');
        }

        $optionsSet = curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'To' => $to,
                'From' => $fromNumber,
                'Body' => $message
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $accountSid . ':' . $authToken,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);
        if (!$optionsSet) {
            curl_close($curl);
            throw new RuntimeException('No se pudo configurar la conexión con Twilio.');
        }

        $response = curl_exec($curl);
        if ($response === false) {
            $error = curl_error($curl);
            curl_close($curl);
            return ['ok' => false, 'error' => $error];
        }

        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if ($status < 200 || $status >= 300) {
            $details = json_decode($response, true);
            $message = is_array($details) && !empty($details['message'])
                ? $details['message']
                : 'Error desconocido';
            return ['ok' => false, 'error' => 'Twilio rechazó la solicitud (HTTP ' . $status . '): ' . $message];
        }

        return ['ok' => true, 'error' => null];
    }

    private static function configuration(): array
    {
        \Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2))->safeLoad();

        $accountSid = self::environmentValue('TWILIO_ACCOUNT_SID');
        $authToken = self::environmentValue('TWILIO_AUTH_TOKEN');
        $fromNumber = self::environmentValue('TWILIO_PHONE_NUMBER');

        if (!$accountSid || !$authToken || !$fromNumber) {
            throw new RuntimeException('Falta configurar TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN y TWILIO_PHONE_NUMBER.');
        }
        if (!extension_loaded('curl')) {
            throw new RuntimeException('La extensión cURL de PHP debe estar habilitada para enviar SMS.');
        }
        if (!preg_match('/^\+[1-9]\d{7,14}$/', $fromNumber)) {
            throw new RuntimeException('TWILIO_PHONE_NUMBER debe estar en formato internacional E.164.');
        }

        return [
            'accountSid' => $accountSid,
            'authToken' => $authToken,
            'fromNumber' => $fromNumber
        ];
    }

    private static function environmentValue(string $name): ?string
    {
        $value = getenv($name);
        if ($value !== false && $value !== '') {
            return $value;
        }

        $value = $_ENV[$name] ?? $_SERVER[$name] ?? null;
        return is_string($value) && $value !== '' ? $value : null;
    }
}
