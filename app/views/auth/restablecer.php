<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - SIGI</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/module-palette.css">
  <?php
  if ($datosSistema['favicon'] != '') {
    $ruta_favicon = BASE_URL . '/images/' . $datosSistema['favicon'];
  } else {
    $ruta_favicon = BASE_URL . '/img/favicon.ico';
  }
  ?>
  <link rel="icon" type="image/x-icon" href="<?= $ruta_favicon ?>">
  <style>
    body {

      min-height: 100vh;
    }

    .login-container {
      min-height: 100vh;
    }

    .card {
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
    }

  </style>
</head>
<?php
//echo password_hash('',PASSWORD_DEFAULT);

?>

<body class="auth-page">
  <div class="container d-flex align-items-center justify-content-center login-container">
    <div class="col-md-6 col-lg-6">
      <div class="card p-4">
        <div class="text-center">
          <?php
          $ruta_logo = BASE_URL . '/img/logo-tecnologico-marca.svg';
          ?>
          <div class="auth-brand">
            <span class="auth-brand__mark">
              <img src="<?= htmlspecialchars($ruta_logo, ENT_QUOTES, 'UTF-8') ?>" alt="Logo tecnológico de SISVENTAS" class="auth-brand__logo">
            </span>
            <h1 class="auth-brand__name">SIGI</h1>
            <p class="auth-brand__tagline">Sistema Integrado de Gestión Institucional</p>
          </div>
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
        <form action="<?= BASE_URL ?>/guardarNuevaPassword" method="post">
          <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
          <div class="form-group">
            <label for="password">Contraseña</label>
            <div class="input-group">
              <input type="password" name="password" id="password" class="form-control" placeholder="Ingrese su nueva Contraseña" required>
              <div class="input-group-append">
                <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                  <i class="fas fa-eye"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="password_confirm">Confirmar contraseña</label>
            <div class="input-group">
              <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="Repita su contraseña" required>
              <div class="input-group-append">
                <span class="input-group-text" id="togglePasswordConfirm" style="cursor: pointer;">
                  <i class="fas fa-eye"></i>
                </span>
              </div>
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Guardar</button>
        </form>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Function to setup toggle for a specific input and button
      function setupToggle(buttonId, inputId) {
        const button = document.querySelector('#' + buttonId);
        const input = document.querySelector('#' + inputId);
        const icon = button.querySelector('i');

        button.addEventListener('click', function() {
          const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
          input.setAttribute('type', type);
          icon.classList.toggle('fa-eye');
          icon.classList.toggle('fa-eye-slash');
        });
      }

      setupToggle('togglePassword', 'password');
      setupToggle('togglePasswordConfirm', 'password_confirm');
    });
  </script>
</body>

</html>