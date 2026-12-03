<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-3">
    <h3>Registrar Nueva Categoría</h3>
    <form action="<?= BASE_URL ?>/admin/categorias/guardar" method="POST">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion"></textarea>
        </div>
        <a class="btn btn-danger" href="<?= BASE_URL ?>/admin/categorias">Cancelar</a>
        <button class="btn btn-success" type="submit">Guardar</button>
    </form>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>