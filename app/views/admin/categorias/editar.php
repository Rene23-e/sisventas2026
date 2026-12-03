<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-3">
    <h3>Editar Categoría</h3>
    <form action="<?= BASE_URL ?>/admin/categorias/actualizar" method="POST">
        <input type="hidden" name="id" value="<?= (int) $categoria['id'] ?>">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input
                type="text"
                class="form-control"
                id="nombre"
                name="nombre"
                value="<?= htmlspecialchars($categoria['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion"><?= htmlspecialchars($categoria['descripcion'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
        <div class="mb-3">
            <label for="activo" class="form-label">Estado</label>
            <select class="form-control" id="activo" name="activo">
                <option value="1" <?= (int) $categoria['activo'] === 1 ? 'selected' : '' ?>>Activo</option>
                <option value="0" <?= (int) $categoria['activo'] === 0 ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </div>
        <a class="btn btn-danger" href="<?= BASE_URL ?>/admin/categorias">Cancelar</a>
        <button class="btn btn-success" type="submit">Actualizar</button>
    </form>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
