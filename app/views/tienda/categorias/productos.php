<?php require __DIR__ . '/../../layouts/header.php'; ?>
<style>
    .category-products {
        --category-ink: #17233c;
        --category-muted: #65728a;
        color: var(--category-ink);
    }

    .category-products__header {
        padding: clamp(22px, 4vw, 36px);
        border-radius: 15px;
        background: linear-gradient(120deg, #102447, #2869b7);
        color: #fff;
    }

    .category-products__header h1 {
        margin: 0 0 8px;
        color: #fff;
        font-size: clamp(1.6rem, 3.5vw, 2.25rem);
        font-weight: 800;
    }

    .category-products__header p {
        margin: 0;
        color: rgba(255, 255, 255, .82);
    }

    .category-products__back {
        display: inline-block;
        margin: 20px 0 16px;
        font-weight: 700;
    }

    .category-product-card {
        overflow: hidden;
        height: 100%;
        border: 1px solid #e8edf4;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 7px 22px rgba(26, 47, 78, .06);
    }

    .category-product-card__visual {
        display: grid;
        min-height: 145px;
        place-items: center;
        background: linear-gradient(145deg, #eff5ff, #e1ebfb);
        color: #285d9e;
    }

    .category-product-card__visual i {
        font-size: 4rem;
    }

    .category-product-card__body {
        padding: 17px;
    }

    .category-product-card h2 {
        min-height: 48px;
        margin: 0 0 8px;
        font-size: 1rem;
        font-weight: 750;
        line-height: 1.4;
    }

    .category-product-card__description {
        min-height: 42px;
        margin-bottom: 12px;
        color: var(--category-muted);
        font-size: .86rem;
        line-height: 1.5;
    }

    .category-product-card__sku {
        display: block;
        margin-bottom: 12px;
        color: #8490a2;
        font-size: .76rem;
    }

    .category-product-card__price {
        color: #142b4c;
        font-size: 1.3rem;
        font-weight: 800;
    }

    .category-product-card__stock {
        color: #217648;
        font-size: .78rem;
        font-weight: 700;
    }

    .category-product-card__stock--empty {
        color: #b33340;
    }

    @media (max-width: 575.98px) {
        .category-product-card h2,
        .category-product-card__description {
            min-height: 0;
        }
    }
</style>

<main class="category-products container-fluid">
    <?php if (!$categoria): ?>
        <section class="alert alert-warning" role="alert">
            <h1 class="h5">Categoría no encontrada</h1>
            <p class="mb-3">La categoría puede haber sido desactivada o no existe.</p>
            <a class="btn btn-outline-primary" href="<?= BASE_URL ?>/tienda/categorias">Volver a categorías</a>
        </section>
    <?php else: ?>
        <section class="category-products__header">
            <h1><?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Productos disponibles en esta categoría.</p>
        </section>

        <a class="category-products__back" href="<?= BASE_URL ?>/tienda/categorias">
            <i class="mdi mdi-arrow-left mr-1" aria-hidden="true"></i> Volver a categorías
        </a>

        <p class="text-muted" role="status">
            <?= count($productos) ?> producto<?= count($productos) === 1 ? '' : 's' ?>
        </p>

        <?php if (empty($productos)): ?>
            <div class="alert alert-info" role="status">No hay productos activos en esta categoría por el momento.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($productos as $producto): ?>
                    <div class="col-sm-6 col-xl-4 mb-4">
                        <article class="category-product-card">
                            <div class="category-product-card__visual" aria-hidden="true">
                                <i class="mdi mdi-chip"></i>
                            </div>
                            <div class="category-product-card__body">
                                <h2><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="category-product-card__description">
                                    <?= htmlspecialchars(
                                        trim((string) ($producto['descripcion'] ?? '')) ?: 'Producto tecnológico de esta categoría.',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </p>
                                <span class="category-product-card__sku">
                                    Código: <?= htmlspecialchars($producto['codigo_sku'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <div class="d-flex align-items-center justify-content-between">
                                    <strong class="category-product-card__price">
                                        S/ <?= number_format((float) $producto['precio_venta'], 2, '.', ',') ?>
                                    </strong>
                                    <span class="category-product-card__stock <?= (int) $producto['stock_actual'] > 0 ? '' : 'category-product-card__stock--empty' ?>">
                                        <?= (int) $producto['stock_actual'] > 0
                                            ? 'Stock: ' . (int) $producto['stock_actual']
                                            : 'Agotado' ?>
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
