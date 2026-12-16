<?php require __DIR__ . '/../../layouts/header.php'; ?>
<style>
    .category-link {
        color: inherit;
        transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }

    .category-link:hover,
    .category-link:focus {
        border-color: #9dbbe3;
        box-shadow: 0 8px 20px rgba(34, 72, 122, .12);
        color: inherit;
        text-decoration: none;
        transform: translateY(-2px);
    }
</style>
<section class="card p-4">
    <h1 class="h3 mb-4">Categorías</h1>
    <?php if (empty($categorias)): ?>
        <div class="alert alert-info mb-0" role="status">No hay categorías activas.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($categorias as $categoria): ?>
                <div class="col-sm-6 col-lg-4 mb-3">
                    <a
                        class="category-link card h-100 p-3 text-decoration-none"
                        href="<?= BASE_URL ?>/tienda/categorias/productos/<?= (int) $categoria['id'] ?>"
                        aria-label="Ver productos de <?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="d-flex align-items-center">
                            <span class="mr-3 text-success" aria-hidden="true">
                                <i class="mdi mdi-view-grid"></i>
                            </span>
                            <h2 class="h5 mb-0"><?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                        </div>
                        <span class="small text-primary mt-3">
                            Ver productos <i class="mdi mdi-arrow-right" aria-hidden="true"></i>
                        </span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
