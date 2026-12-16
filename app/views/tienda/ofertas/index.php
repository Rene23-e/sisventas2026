<?php require __DIR__ . '/../../layouts/header.php'; ?>
<style>
    .offers-page {
        --offers-ink: #17233c;
        --offers-muted: #65728a;
        --offers-accent: #1d67d5;
        color: var(--offers-ink);
    }

    .offers-hero {
        position: relative;
        overflow: hidden;
        padding: clamp(26px, 5vw, 48px);
        border-radius: 18px;
        background: linear-gradient(120deg, #102447 0%, #1c4c89 58%, #3479d2 100%);
        color: #fff;
        box-shadow: 0 16px 36px rgba(27, 62, 111, .18);
    }

    .offers-hero::after {
        position: absolute;
        top: -110px;
        right: -35px;
        width: 300px;
        height: 300px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 50%;
        box-shadow: 0 0 0 35px rgba(255, 255, 255, .05), 0 0 0 70px rgba(255, 255, 255, .04);
        content: "";
        pointer-events: none;
    }

    .offers-hero__content {
        position: relative;
        z-index: 1;
        max-width: 650px;
    }

    .offers-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        color: #c9e0ff;
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .offers-hero h1 {
        margin-bottom: 12px;
        color: #fff;
        font-size: clamp(1.8rem, 4vw, 2.7rem);
        font-weight: 800;
        letter-spacing: -.04em;
    }

    .offers-hero p {
        max-width: 530px;
        margin-bottom: 22px;
        color: rgba(255, 255, 255, .82);
        line-height: 1.65;
    }

    .offers-hero .btn {
        padding: 10px 18px;
        border: 0;
        border-radius: 9px;
        background: #fff;
        color: #174b8d;
        font-weight: 700;
    }

    .offers-heading {
        margin: 32px 0 18px;
    }

    .offers-heading h2 {
        margin-bottom: 4px;
        font-size: 1.35rem;
        font-weight: 750;
    }

    .offers-heading p {
        margin: 0;
        color: var(--offers-muted);
    }

    .offer-card {
        overflow: hidden;
        height: 100%;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 7px 22px rgba(26, 47, 78, .06);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .offer-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px rgba(26, 47, 78, .12);
    }

    .offer-card__visual {
        position: relative;
        display: grid;
        min-height: 160px;
        place-items: center;
        background: linear-gradient(145deg, #eff5ff, #e1ebfb);
        color: #285d9e;
    }

    .offer-card__visual i {
        font-size: 4.5rem;
    }

    .offer-card__discount {
        position: absolute;
        top: 14px;
        left: 14px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #e33e50;
        color: #fff;
        font-size: .76rem;
        font-weight: 800;
    }

    .offer-card__tag {
        position: absolute;
        top: 14px;
        right: 14px;
        padding: 6px 9px;
        border: 1px solid rgba(40, 93, 158, .14);
        border-radius: 999px;
        background: rgba(255, 255, 255, .82);
        color: #285d9e;
        font-size: .7rem;
        font-weight: 700;
    }

    .offer-card__content {
        padding: 18px;
    }

    .offer-card__category {
        color: var(--offers-accent);
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .offer-card h3 {
        min-height: 48px;
        margin: 7px 0;
        font-size: 1.02rem;
        font-weight: 750;
        line-height: 1.4;
    }

    .offer-card__description {
        min-height: 44px;
        margin-bottom: 16px;
        color: var(--offers-muted);
        font-size: .88rem;
        line-height: 1.5;
    }

    .offer-card__price {
        display: flex;
        align-items: baseline;
        gap: 9px;
        margin-bottom: 15px;
    }

    .offer-card__price strong {
        color: #142b4c;
        font-size: 1.4rem;
        font-weight: 800;
    }

    .offer-card__price del {
        color: #8994a6;
        font-size: .88rem;
    }

    .offers-note {
        margin-top: 20px;
        border: 0;
        border-radius: 10px;
        background: #f0f5fc;
        color: #586780;
        font-size: .85rem;
    }

    @media (max-width: 575.98px) {
        .offer-card__visual {
            min-height: 140px;
        }

        .offer-card h3,
        .offer-card__description {
            min-height: 0;
        }
    }
</style>

<main class="offers-page container-fluid">
    <section class="offers-hero">
        <div class="offers-hero__content">
            <span class="offers-hero__eyebrow">
                <i class="mdi mdi-lightning-bolt" aria-hidden="true"></i>
                Ofertas para tu próximo upgrade
            </span>
            <h1>Tecnología que te inspira. Precios que te convienen.</h1>
            <p>Encuentra laptops, monitores, almacenamiento y accesorios para estudiar, trabajar o llevar tu setup al siguiente nivel.</p>
            <a class="btn" href="<?= BASE_URL ?>/tienda/categorias">
                Explorar categorías <i class="mdi mdi-arrow-right ml-1" aria-hidden="true"></i>
            </a>
        </div>
    </section>

    <div class="offers-heading">
        <h2>Promociones destacadas</h2>
        <p>Descuentos en equipos y accesorios tecnológicos seleccionados.</p>
    </div>

    <?php if (!empty($ofertas)): ?>
        <div class="row">
            <?php foreach ($ofertas as $oferta): ?>
                <?php
                $descuento = (int) round((1 - $oferta['precio'] / $oferta['precio_anterior']) * 100);
                $formatearPrecio = static function ($precio) {
                    return 'S/ ' . number_format((float) $precio, 2, '.', ',');
                };
                ?>
                <div class="col-sm-6 col-xl-4 mb-4">
                    <article class="offer-card">
                        <div class="offer-card__visual" aria-hidden="true">
                            <span class="offer-card__discount">-<?= $descuento ?>%</span>
                            <span class="offer-card__tag"><?= htmlspecialchars($oferta['etiqueta'], ENT_QUOTES, 'UTF-8') ?></span>
                            <i class="mdi <?= htmlspecialchars($oferta['icono'], ENT_QUOTES, 'UTF-8') ?>"></i>
                        </div>
                        <div class="offer-card__content">
                            <span class="offer-card__category"><?= htmlspecialchars($oferta['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3><?= htmlspecialchars($oferta['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="offer-card__description"><?= htmlspecialchars($oferta['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="offer-card__price">
                                <strong><?= $formatearPrecio($oferta['precio']) ?></strong>
                                <del><?= $formatearPrecio($oferta['precio_anterior']) ?></del>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info" role="status">No hay ofertas disponibles en este momento.</div>
    <?php endif; ?>

    <p class="offers-note alert" role="note">
        Precios de muestra: confirma precios, stock y vigencia antes de publicar las promociones.
    </p>
</main>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
