<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card p-4">
    <div class="d-flex align-items-center mb-4">
        <img
            class="rounded-circle mr-3"
            src="<?= BASE_URL ?>/img/user.png"
            alt=""
            width="64"
            height="64">
        <div>
            <h1 class="h3 mb-1">Mi perfil</h1>
            <p class="text-muted mb-0">Consulta la información de tu cuenta.</p>
        </div>
    </div>

    <?php if (!$usuario): ?>
        <div class="alert alert-warning mb-0" role="alert">
            No se encontró la información de tu cuenta.
        </div>
    <?php else: ?>
        <dl class="row mb-4">
            <dt class="col-sm-3">Nombre</dt>
            <dd class="col-sm-9"><?= htmlspecialchars(trim($usuario['nombre'] . ' ' . $usuario['apellidos']), ENT_QUOTES, 'UTF-8') ?></dd>

            <dt class="col-sm-3">Correo electrónico</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></dd>

            <dt class="col-sm-3">Teléfono</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($usuario['telefono'] ?? 'No registrado', ENT_QUOTES, 'UTF-8') ?></dd>

            <dt class="col-sm-3">Rol</dt>
            <dd class="col-sm-9"><?= (int) $usuario['rol_id'] === 1 ? 'Administrador' : 'Cliente' ?></dd>
        </dl>

        <hr>
        <h2 class="h5 mb-3">Cambiar contraseña</h2>
        <form action="<?= BASE_URL ?>/perfil/cambiarPassword" method="post" class="mb-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="current_password">Contraseña actual</label>
                <input
                    class="form-control"
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    required>
            </div>

            <div class="form-group">
                <label for="new_password">Nueva contraseña</label>
                <input
                    class="form-control"
                    type="password"
                    id="new_password"
                    name="new_password"
                    minlength="8"
                    autocomplete="new-password"
                    required>
                <small class="form-text text-muted">Usa al menos 8 caracteres, una mayúscula, un número y un símbolo.</small>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirmar nueva contraseña</label>
                <input
                    class="form-control"
                    type="password"
                    id="password_confirm"
                    name="password_confirm"
                    minlength="8"
                    autocomplete="new-password"
                    required>
            </div>

            <button class="btn btn-success" type="submit">Actualizar contraseña</button>
        </form>
    <?php endif; ?>

    <div>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/tienda">Volver a la tienda</a>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
