<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="card p-3">
    <h3 class="text-center text-success text-uppercase">Registrar nueva venta</h3>

    <form action="<?= BASE_URL ?>/admin/ventas/guardar" method="post" id="formNuevaVenta">
        <div class="row">
            <div class="col-md-4 form-group">
                <label for="usuario_id">Cliente:</label>
                <select name="usuario_id" id="usuario_id" class="form-control" required>
                    <option value="">Seleccione un cliente</option>
                    <?php foreach ($usuarios as $usuario): ?>
                        <option value="<?= (int) $usuario['id'] ?>">
                            <?= htmlspecialchars($usuario['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4 form-group">
                <label for="metodo_pago">Método de pago:</label>
                <input type="text" name="metodo_pago" id="metodo_pago" class="form-control"
                       maxlength="50" required placeholder="Ej. efectivo, tarjeta, transferencia">
            </div>

            <div class="col-md-4 form-group">
                <label for="estado">Estado:</label>
                <select name="estado" id="estado" class="form-control" required>
                    <option value="Pendiente">Pendiente</option>
                    <option value="Pagado">Pagado</option>
                    <option value="Enviado">Enviado</option>
                    <option value="Entregado">Entregado</option>
                    <option value="Cancelado">Cancelado</option>
                </select>
            </div>
        </div>

        <hr>
        <h5>Productos</h5>

        <div id="filasProductos">
            <div class="row item-producto mb-2">
                <div class="col-md-8">
                    <select name="producto_id[]" class="form-control producto-select" required>
                        <option value="">Seleccione un producto</option>
                        <?php foreach ($productos as $producto): ?>
                            <option value="<?= (int) $producto['id'] ?>"
                                    data-stock="<?= (int) $producto['stock_actual'] ?>"
                                    data-precio="<?= htmlspecialchars($producto['precio_venta']) ?>">
                                <?= htmlspecialchars($producto['codigo_sku'] . ' - ' . $producto['nombre']) ?>
                                | Stock: <?= (int) $producto['stock_actual'] ?>
                                | S/ <?= number_format((float) $producto['precio_venta'], 2) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="cantidad[]" class="form-control cantidad-input"
                           min="1" value="1" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm eliminar-fila">
                        <i class="fa fa-trash"></i> Quitar
                    </button>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-outline-primary btn-sm mb-3" id="agregarProducto">
            <i class="fa fa-plus"></i> Agregar producto
        </button>

        <div class="text-center">
            <a href="<?= BASE_URL ?>/admin/ventas" class="btn btn-danger">
                <i class="fas fa-times"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Guardar venta
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const contenedor = document.getElementById('filasProductos');

    document.getElementById('agregarProducto').addEventListener('click', function () {
        const fila = contenedor.querySelector('.item-producto').cloneNode(true);
        fila.querySelector('select').selectedIndex = 0;
        fila.querySelector('.cantidad-input').value = 1;
        contenedor.appendChild(fila);
    });

    contenedor.addEventListener('click', function (event) {
        if (event.target.closest('.eliminar-fila') && contenedor.querySelectorAll('.item-producto').length > 1) {
            event.target.closest('.item-producto').remove();
        }
    });

    contenedor.addEventListener('change', function (event) {
        if (!event.target.classList.contains('producto-select')) return;
        const opcion = event.target.options[event.target.selectedIndex];
        const fila = event.target.closest('.item-producto');
        const cantidad = fila.querySelector('.cantidad-input');
        cantidad.max = opcion.dataset.stock || '';
    });
});
</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>