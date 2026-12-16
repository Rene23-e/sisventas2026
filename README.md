# SIGI MVC

Sistema de Gestión Institucional con arquitectura MVC en PHP.

## Requisitos
- PHP 8.2+
- Composer
- Apache (para URLs amigables)

## Instalación
1. Ejecuta `composer install`
2. Configura `config/config.php`
3. Coloca tu proyecto en el directorio del servidor
4. Accede mediante `http://localhost/sigi`

## Recuperación de contraseña

La pantalla envía un código de 6 dígitos por correo o SMS a una cuenta activa
de `usuarios`. El código vence en 10 minutos y permite hasta 5 intentos.
Después de verificarlo, el usuario puede establecer una contraseña nueva.
Ingresa el código en la misma sesión del navegador desde la que lo solicitaste.
Copia `.env.example` a `.env` en la raíz del proyecto y completa los valores
del canal que utilizarás.

### Correo

- `SMTP_HOST`
- `SMTP_PORT` (587 por defecto)
- `SMTP_USERNAME`
- `SMTP_PASSWORD`
- `SMTP_FROM_EMAIL` (opcional; usa `SMTP_USERNAME` si no se define)
- `SMTP_FROM_NAME` (opcional; usa `SIGI` si no se define)
- `SMTP_ENCRYPTION` (`tls` por defecto; también admite `ssl`)

El remitente debe estar autorizado por tu proveedor SMTP. En Gmail, por
ejemplo, se requiere una contraseña de aplicación; no uses la contraseña normal
de la cuenta. No subas el archivo `.env` al repositorio. Si SMTP no está
configurado o el servidor rechaza el envío, la pantalla de recuperación
mostrará un error en lugar de confirmar que el correo fue enviado.

### SMS (Twilio)

Configura `TWILIO_ACCOUNT_SID`, `TWILIO_AUTH_TOKEN` y `TWILIO_PHONE_NUMBER`
con los datos de tu cuenta y un número remitente habilitado para SMS. La
extensión cURL de PHP debe estar activa. En cuentas de prueba de Twilio, el
número destinatario debe estar verificado.

El número del usuario puede guardarse como 9 dígitos o con el prefijo `+51`.
`RECOVERY_BASE_URL` solo se necesita para la ruta de restablecimiento por
enlace; el flujo de código de recuperación no depende de esa URL.