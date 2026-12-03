<?php require __DIR__ . '/../../layouts/header.php'; ?>

<div class="card p-3">
    <h3 class="text-center fw-bold text-success fst-italic text-uppercase">
        Lista de ventas
    </h3>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="<?= BASE_URL ?>/admin/ventas/nuevo" class="btn btn-success">
            Nueva venta
        </a>
        <input type="text" id="buscarVenta" class="form-control w-25" placeholder="Buscar venta...">
    </div>

    <table id="tablaVentas" class="table table-hover align-middle mb-0">
        <thead class="table-primary text-primary text-uppercase border-bottom">
            <tr>
                <th>Nro</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Método de pago</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventas as $indice => $venta): ?>
                <tr>
                    <td><?= $indice + 1 ?></td>
                    <td><?= htmlspecialchars($venta['usuario_nombre']) ?></td>
                    <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($venta['fecha_venta']))) ?></td>
                    <td>S/ <?= number_format((float) $venta['total_venta'], 2) ?></td>
                    <td><?= htmlspecialchars($venta['metodo_pago']) ?></td>
                    <td>
                        <?php
                        $clasesEstado = [
                            'Pendiente' => 'warning',
                            'Pagado' => 'success',
                            'Enviado' => 'primary',
                            'Entregado' => 'success',
                            'Cancelado' => 'danger'
                        ];
                        $claseEstado = $clasesEstado[$venta['estado']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $claseEstado ?>">
                            <?= htmlspecialchars($venta['estado']) ?>
                        </span>
                    </td>
                    <td>
                        <a class="btn btn-outline-primary"
                           title="Ver detalle"
                           href="<?= BASE_URL ?>/admin/ventas/ver/<?= (int) $venta['id'] ?>">
                            <i class="fa fa-eye"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($ventas)): ?>
                <tr>
                    <td colspan="7" class="text-center">No hay ventas registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    document.getElementById('buscarVenta').addEventListener('input', function () {
        const busqueda = this.value.toLowerCase();
        document.querySelectorAll('#tablaVentas tbody tr').forEach(function (fila) {
            fila.style.display = fila.textContent.toLowerCase().includes(busqueda) ? '' : 'none';
        });
    });
</script>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>