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
                <button type="button" class="btn btn-outline-success btn-sm mt-2"
                        data-toggle="modal" data-target="#modalNuevoCliente">
                    <i class="fa fa-user-plus"></i> Agregar cliente nuevo
                </button>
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

<div class="modal fade" id="modalNuevoCliente" tabindex="-1" role="dialog"
     aria-labelledby="modalNuevoClienteTitulo" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalNuevoClienteTitulo">Agregar cliente nuevo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formNuevoCliente" data-no-loader>
                <div class="modal-body">
                    <div id="errorNuevoCliente" class="alert alert-danger d-none" role="alert"></div>
                    <div class="form-group">
                        <label for="nuevoClienteNombre">Nombre:</label>
                        <input type="text" name="nombre" id="nuevoClienteNombre"
                               class="form-control" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="nuevoClienteApellidos">Apellidos:</label>
                        <input type="text" name="apellidos" id="nuevoClienteApellidos"
                               class="form-control" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="nuevoClienteEmail">Correo electrónico:</label>
                        <input type="email" name="email" id="nuevoClienteEmail"
                               class="form-control" maxlength="150" required>
                    </div>
                    <div class="form-group">
                        <label for="nuevoClienteTelefono">Teléfono:</label>
                        <input type="text" name="telefono" id="nuevoClienteTelefono"
                               class="form-control" maxlength="20">
                    </div>
                    <small class="form-text text-muted">
                        El cliente podrá establecer su contraseña desde la opción de recuperación de contraseña.
                    </small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success" id="guardarNuevoCliente">
                        <i class="fa fa-user-plus"></i> Guardar cliente
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const contenedor = document.getElementById('filasProductos');
    const clienteSelect = document.getElementById('usuario_id');
    const formNuevoCliente = document.getElementById('formNuevoCliente');
    const botonGuardarCliente = document.getElementById('guardarNuevoCliente');
    const errorNuevoCliente = document.getElementById('errorNuevoCliente');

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

    formNuevoCliente.addEventListener('submit', async function (event) {
        event.preventDefault();
        errorNuevoCliente.classList.add('d-none');
        botonGuardarCliente.disabled = true;

        try {
            const respuesta = await fetch('<?= BASE_URL ?>/admin/ventas/crearCliente', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(new FormData(formNuevoCliente)).toString()
            });
            const resultado = await respuesta.json();

            if (!respuesta.ok) {
                throw new Error(resultado.message || 'No se pudo registrar el cliente.');
            }

            clienteSelect.add(new Option(resultado.nombre, resultado.id, true, true));
            formNuevoCliente.reset();
            $('#modalNuevoCliente').modal('hide');
        } catch (error) {
            errorNuevoCliente.textContent = error.message || 'No se pudo registrar el cliente.';
            errorNuevoCliente.classList.remove('d-none');
        } finally {
            botonGuardarCliente.disabled = false;
        }
    });
});
</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>