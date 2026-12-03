<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-success text-uppercase mb-0">Detalle de venta #<?= (int) $venta['id'] ?></h3>
        <a href="<?= BASE_URL ?>/admin/ventas" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <strong>Cliente:</strong>
            <?= htmlspecialchars($venta['usuario_nombre']) ?>
        </div>
        <div class="col-md-3"><strong>Fecha:</strong><?= htmlspecialchars(date('d/m/Y H:i', strtotime($venta['fecha_venta']))) ?>
        </div>
<div class="col-md-3">
    <strong>Método de pago:</strong>
    <select name="metodo_pago" class="form-select">
        <option value="">Seleccione un método</option>
        <option value="Efectivo" <?= $venta['metodo_pago'] == 'Efectivo' ? 'selected' : '' ?>>Efectivo</option>
        <option value="Yape" <?= $venta['metodo_pago'] == 'Yape' ? 'selected' : '' ?>>Yape</option>
        <option value="Plin" <?= $venta['metodo_pago'] == 'Plin' ? 'selected' : '' ?>>Plin</option>
        <option value="Tarjeta" <?= $venta['metodo_pago'] == 'Tarjeta' ? 'selected' : '' ?>>Tarjeta</option>
        <option value="Transferencia" <?= $venta['metodo_pago'] == 'Transferencia' ? 'selected' : '' ?>>Transferencia</option>
    </select>
</div>
        <div class="col-md-3"><strong>Estado:</strong><?= htmlspecialchars($venta['estado']) ?>
        </div>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-primary">
            <tr>
                <th>Código</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detalle as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['codigo_sku']) ?></td>
                    <td><?= htmlspecialchars($item['producto_nombre']) ?></td>
                    <td><?= (int) $item['cantidad'] ?></td>
                    <td>S/ <?= number_format((float) $item['precio_unitario'], 2) ?></td>
                    <td>S/ <?= number_format((float) $item['subtotal'], 2) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($detalle)): ?>
                <tr>
                    <td colspan="5" class="text-center">Esta venta no tiene productos registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Total:</th>
                <th>S/ <?= number_format((float) $venta['total_venta'], 2) ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>