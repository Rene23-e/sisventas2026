<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar contraseña - SIGI</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/module-palette.css">
    <?php
    // Favicon
    $ruta_favicon = !empty($datosSistema['favicon'])
        ? BASE_URL . '/images/' . $datosSistema['favicon']
        : BASE_URL . '/img/favicon.ico';

    // Logo
    $ruta_logo = BASE_URL . '/img/logo-tecnologico-marca.svg';

    ?>
    <link rel="icon" type="image/x-icon" href="<?= htmlspecialchars($ruta_favicon) ?>">
    <style>
        body {
            min-height: 100vh;
        }

        .login-container {
            min-height: 100vh;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        }

        .recovery-methods {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .recovery-method {
            position: relative;
            margin: 0;
            cursor: pointer;
        }

        .recovery-method input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .recovery-method span {
            display: flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px;
            border: 1px solid #dfe7ef;
            border-radius: 10px;
            background: #fff;
            color: #607187;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .recovery-method input:checked + span {
            border-color: #8ba9c6;
            background: #edf3fa;
            color: #345a7c;
            font-weight: 600;
        }

        .recovery-method input:focus-visible + span {
            outline: 3px solid rgba(139, 169, 198, .3);
            outline-offset: 2px;
        }

        .recovery-code-panel {
            padding: 16px;
            border: 1px solid #e3eaf2;
            border-radius: 12px;
            background: #f8fafc;
        }

        .recovery-code-panel > p {
            color: #64748b;
        }

    </style>
</head>

<body class="auth-page">
    <div class="container d-flex align-items-center justify-content-center login-container">
        <div class="col-md-6 col-lg-6">
            <div class="card p-4">
                <div class="text-center">
                    <?php
                    ?>
                    <div class="auth-brand">
                        <span class="auth-brand__mark">
                            <img src="<?= htmlspecialchars($ruta_logo, ENT_QUOTES, 'UTF-8') ?>" alt="Logo tecnológico de SISVENTAS" class="auth-brand__logo">
                        </span>
                        <h1 class="auth-brand__name"><?= htmlspecialchars($datosSistema['nombre_corto'] ?? 'SIGI') ?></h1>
                        <p class="auth-brand__tagline">Sistema de Gestión Institucional</p>
                    </div>
                    <p>Recuperar contraseña</p>
                </div>

                <?php if (!empty($_SESSION['flash_success'])): ?>
                    <div class="alert alert-success alert-dismissible">
                        <?= $_SESSION['flash_success'] ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php unset($_SESSION['flash_success']); ?>
                <?php endif; ?>

                <?php if (!empty($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <?= $_SESSION['flash_error'] ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>

                <form id="formRecuperar" action="<?= BASE_URL ?>/enviarRecuperacion" method="POST">
                    <fieldset class="mb-3">
                        <legend class="col-form-label pt-0">¿Dónde quieres recibir el código?</legend>
                        <div class="recovery-methods">
                            <label class="recovery-method">
                                <input type="radio" name="channel" value="email" <?= $recoveryChannel === 'email' ? 'checked' : '' ?>>
                                <span><i class="fas fa-envelope" aria-hidden="true"></i> Correo</span>
                            </label>
                            <label class="recovery-method">
                                <input type="radio" name="channel" value="sms" <?= $recoveryChannel === 'sms' ? 'checked' : '' ?>>
                                <span><i class="fas fa-mobile-alt" aria-hidden="true"></i> Celular</span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="form-group">
                        <label id="contactLabel" for="contact"><?= $recoveryChannel === 'sms' ? 'Número de celular' : 'Correo electrónico' ?></label>
                        <input
                            type="<?= $recoveryChannel === 'sms' ? 'tel' : 'email' ?>"
                            name="contact"
                            id="contact"
                            class="form-control"
                            value="<?= htmlspecialchars($recoveryContact, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="<?= $recoveryChannel === 'sms' ? 'Ej. 987654321 o +51 987654321' : 'Ingrese su correo' ?>"
                            autocomplete="<?= $recoveryChannel === 'sms' ? 'tel' : 'email' ?>"
                            aria-describedby="contactHelp"
                            required
                            autofocus>
                        <small class="form-text text-muted" id="contactHelp">
                            <?= $recoveryChannel === 'sms' ? 'Ingresa tu celular peruano de 9 dígitos.' : 'Usa el correo registrado en tu cuenta.' ?>
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" id="sendCodeButton">
                        <?= !empty($codePending) ? 'Enviar otro código' : 'Enviar código' ?>
                    </button>
                </form>

                <?php if (!empty($codePending)): ?>
                    <div class="recovery-code-panel mt-4">
                        <p class="mb-3">Ingresa el código de 6 dígitos que recibiste. Vence en 10 minutos.</p>
                        <form id="formVerificarCodigo" action="<?= BASE_URL ?>/restablecer" method="POST">
                            <div class="form-group">
                                <label for="code">Código de verificación</label>
                                <input
                                    type="text"
                                    name="code"
                                    id="code"
                                    class="form-control text-center"
                                    inputmode="numeric"
                                    pattern="[0-9]{6}"
                                    minlength="6"
                                    maxlength="6"
                                    autocomplete="one-time-code"
                                    placeholder="••••••"
                                    required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block" id="verifyCodeButton">Verificar código</button>
                        </form>
                    </div>
                <?php endif; ?>

                <a href="<?= BASE_URL ?>/login" class="btn btn-link btn-block mt-3">Volver al inicio de sesión</a>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const form = document.getElementById('formRecuperar');
            const contact = document.getElementById('contact');
            const label = document.getElementById('contactLabel');
            const help = document.getElementById('contactHelp');

            function updateContactField() {
                const isSms = document.querySelector('input[name="channel"]:checked').value === 'sms';
                label.textContent = isSms ? 'Número de celular' : 'Correo electrónico';
                contact.type = isSms ? 'tel' : 'email';
                contact.autocomplete = isSms ? 'tel' : 'email';
                contact.placeholder = isSms
                    ? 'Ej. 987654321 o +51 987654321'
                    : 'Ingrese su correo';
                help.textContent = isSms
                    ? 'Ingresa tu celular peruano de 9 dígitos.'
                    : 'Usa el correo registrado en tu cuenta.';
            }

            document.querySelectorAll('input[name="channel"]').forEach(function(option) {
                option.addEventListener('change', updateContactField);
            });

            form.addEventListener('submit', function() {
                const button = document.getElementById('sendCodeButton');
                button.disabled = true;
                button.textContent = 'Enviando código...';
            });

            const verifyForm = document.getElementById('formVerificarCodigo');
            if (verifyForm) {
                verifyForm.addEventListener('submit', function() {
                    const button = document.getElementById('verifyCodeButton');
                    button.disabled = true;
                    button.textContent = 'Verificando...';
                });
            }
        })();
    </script>
</body>

</html>