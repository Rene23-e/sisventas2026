<?php require __DIR__ . '/../layouts/header.php'; ?>
<style>
    .store-home {
        max-width: 1240px;
        margin: 0 auto;
        padding: 4px 12px 30px;
    }

    .store-carousel {
        overflow: hidden;
        margin: 14px auto 24px;
        border: 1px solid rgba(47, 105, 156, .2);
        border-radius: 24px;
        background: #0c1c31;
        box-shadow: 0 22px 55px rgba(13, 39, 68, .2);
    }

    .store-carousel .carousel-item {
        height: 430px;
        overflow: hidden;
    }

    .store-slide {
        position: relative;
        display: flex;
        height: 100%;
        align-items: center;
        overflow: hidden;
        padding: clamp(28px, 5vw, 64px);
        color: #fff;
    }

    .store-slide::before,
    .store-slide::after {
        position: absolute;
        border: 1px solid rgba(142, 226, 255, .16);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .store-slide::before {
        top: -52%;
        left: 3%;
        width: 58%;
        aspect-ratio: 1;
    }

    .store-slide::after {
        right: -15%;
        bottom: -88%;
        width: 70%;
        aspect-ratio: 1;
    }

    .store-slide--welcome {
        background: radial-gradient(circle at 23% 60%, rgba(19, 184, 209, .2), transparent 30%),
            linear-gradient(115deg, #081727 0%, #102d4d 55%, #12627e 100%);
    }

    .store-slide--offers {
        background: radial-gradient(circle at 22% 55%, rgba(186, 116, 255, .23), transparent 32%),
            linear-gradient(115deg, #15132f 0%, #34245e 58%, #6142a0 100%);
    }

    .store-slide--categories {
        background: radial-gradient(circle at 22% 55%, rgba(33, 215, 201, .2), transparent 32%),
            linear-gradient(115deg, #092333 0%, #0c4e67 58%, #137d8d 100%);
    }

    .store-slide__badge {
        position: absolute;
        top: 30px;
        left: clamp(28px, 5vw, 64px);
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        border: 1px solid rgba(255, 255, 255, .17);
        border-radius: 999px;
        background: rgba(255, 255, 255, .09);
        color: #e4faff;
        font-size: .73rem;
        font-weight: 700;
        letter-spacing: .09em;
        text-transform: uppercase;
        backdrop-filter: blur(8px);
    }

    .store-slide__badge i {
        color: #75e6f4;
        font-size: 1rem;
    }

    .store-slide__illustration {
        position: absolute;
        top: 53%;
        left: 11%;
        z-index: 1;
        display: grid;
        width: clamp(190px, 25vw, 285px);
        aspect-ratio: 1;
        place-items: center;
        border: 1px solid rgba(130, 228, 255, .45);
        border-radius: 50%;
        background: radial-gradient(circle at 35% 30%, rgba(113, 231, 245, .21), rgba(31, 98, 147, .12) 65%);
        box-shadow: 0 0 65px rgba(42, 206, 232, .15), inset 0 0 45px rgba(255, 255, 255, .06);
        transform: translateY(-42%);
    }

    .store-slide__illustration::before {
        position: absolute;
        width: 72%;
        aspect-ratio: 1;
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: 50%;
        content: "";
    }

    .store-slide__illustration i {
        position: relative;
        color: #8ceaf5;
        font-size: clamp(5rem, 9vw, 7.5rem);
        filter: drop-shadow(0 10px 24px rgba(81, 221, 242, .24));
    }

    .store-slide--offers .store-slide__illustration i {
        color: #d7b4ff;
        filter: drop-shadow(0 10px 24px rgba(193, 139, 255, .25));
    }

    .store-slide--categories .store-slide__illustration i {
        color: #84f0d7;
        filter: drop-shadow(0 10px 24px rgba(88, 244, 211, .22));
    }

    .store-slide__caption {
        position: relative;
        z-index: 2;
        max-width: 49%;
        margin: 35px 2% 0 auto;
    }

    .store-slide__caption > span {
        display: block;
        margin-bottom: 12px;
        color: #89e8f4;
        font-size: .76rem;
        font-weight: 800;
        letter-spacing: .15em;
        text-transform: uppercase;
    }

    .store-slide--offers .store-slide__caption > span {
        color: #d8b8ff;
    }

    .store-slide--categories .store-slide__caption > span {
        color: #91efdc;
    }

    .store-slide__caption h1,
    .store-slide__caption h2 {
        margin: 0 0 12px;
        color: #fff;
        font-size: clamp(2rem, 4vw, 3.25rem);
        font-weight: 800;
        letter-spacing: -.045em;
        line-height: 1.08;
    }

    .store-slide__caption p {
        max-width: 490px;
        margin: 0 0 22px;
        color: rgba(236, 246, 255, .78);
        font-size: clamp(.95rem, 1.4vw, 1.05rem);
        line-height: 1.65;
    }

    .store-slide__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .store-slide__button {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border: 1px solid #fff;
        border-radius: 9px;
        background: #fff;
        color: #122b47;
        font-size: .9rem;
        font-weight: 800;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .store-slide__button:hover,
    .store-slide__button:focus {
        color: #122b47;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
    }

    .store-slide__button--outline {
        border-color: rgba(255, 255, 255, .35);
        background: rgba(255, 255, 255, .08);
        color: #fff;
    }

    .store-slide__button--outline:hover,
    .store-slide__button--outline:focus {
        background: rgba(255, 255, 255, .16);
        color: #fff;
    }

    .store-carousel .carousel-control-prev,
    .store-carousel .carousel-control-next {
        z-index: 3;
        width: 7%;
        opacity: 1;
    }

    .store-carousel .carousel-control-prev-icon,
    .store-carousel .carousel-control-next-icon {
        width: 40px;
        height: 40px;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: 50%;
        background-color: rgba(4, 17, 33, .45);
        background-size: 42%;
        box-shadow: 0 5px 16px rgba(0, 0, 0, .15);
    }

    .store-highlights {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin: 0 auto;
    }

    .store-highlight {
        display: flex;
        min-height: 92px;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border: 1px solid #e6edf5;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 7px 22px rgba(21, 49, 80, .05);
    }

    .store-highlight__icon {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border-radius: 13px;
        background: #edf6ff;
        color: #2367a9;
        font-size: 1.5rem;
    }

    .store-highlight strong {
        display: block;
        margin-bottom: 3px;
        color: #17314f;
        font-size: .93rem;
    }

    .store-highlight span {
        color: #718198;
        font-size: .81rem;
        line-height: 1.4;
    }

    .store-highlight--link {
        transition: border-color .18s ease, transform .18s ease, box-shadow .18s ease;
    }

    .store-highlight--link:hover,
    .store-highlight--link:focus {
        border-color: #b6d2ed;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(21, 49, 80, .1);
    }

    .store-products {
        margin-top: 42px;
    }

    .store-products__heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 20px;
    }

    .store-products__eyebrow {
        display: block;
        margin-bottom: 6px;
        color: #2672ac;
        font-size: .73rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .store-products__heading h2 {
        margin: 0 0 5px;
        color: #142b4c;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 800;
        letter-spacing: -.035em;
    }

    .store-products__heading p {
        margin: 0;
        color: #718198;
    }

    .store-products__count {
        flex: 0 0 auto;
        padding: 8px 12px;
        border: 1px solid #dce8f4;
        border-radius: 999px;
        background: #fff;
        color: #43627f;
        font-size: .82rem;
        font-weight: 700;
    }

    .store-product-card {
        overflow: hidden;
        height: 100%;
        border: 1px solid #e6edf5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(21, 49, 80, .06);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .store-product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(21, 49, 80, .12);
    }

    .store-product-card__visual {
        position: relative;
        display: grid;
        min-height: 150px;
        place-items: center;
        background: radial-gradient(circle at 50% 40%, rgba(84, 191, 226, .18), transparent 38%),
            linear-gradient(140deg, #eff7ff, #e1edf9);
        color: #2f74aa;
    }

    .store-product-card__visual > i {
        font-size: 4.3rem;
    }

    .store-product-card__availability {
        position: absolute;
        top: 13px;
        right: 13px;
        padding: 5px 9px;
        border-radius: 999px;
        background: #e4f6ed;
        color: #24784b;
        font-size: .72rem;
        font-weight: 700;
    }

    .store-product-card__availability--empty {
        background: #fff0f0;
        color: #b33340;
    }

    .store-product-card__body {
        padding: 17px;
    }

    .store-product-card__category {
        color: #2672ac;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .store-product-card h3 {
        min-height: 46px;
        margin: 7px 0;
        color: #182f4b;
        font-size: 1rem;
        font-weight: 750;
        line-height: 1.4;
    }

    .store-product-card__description {
        display: -webkit-box;
        min-height: 40px;
        margin: 0 0 12px;
        overflow: hidden;
        color: #718198;
        font-size: .86rem;
        line-height: 1.5;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .store-product-card__sku {
        display: block;
        margin-bottom: 12px;
        color: #8794a5;
        font-size: .75rem;
    }

    .store-product-card__price {
        color: #142b4c;
        font-size: 1.25rem;
        font-weight: 800;
    }

    .store-product-card__stock {
        color: #718198;
        font-size: .78rem;
    }

    .store-product-card__category-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 15px;
        color: #2367a9;
        font-size: .84rem;
        font-weight: 700;
    }

    .store-product-card__category-link:hover {
        color: #124a80;
        text-decoration: none;
    }

    @media (max-width: 767.98px) {
        .store-home {
            padding: 0 4px 22px;
        }

        .store-carousel {
            margin-top: 8px;
            border-radius: 17px;
        }

        .store-carousel .carousel-item {
            height: 480px;
        }

        .store-slide {
            align-items: flex-end;
            padding: 24px;
        }

        .store-slide__badge {
            top: 20px;
            left: 50%;
            max-width: calc(100% - 36px);
            overflow: hidden;
            white-space: nowrap;
            transform: translateX(-50%);
        }

        .store-slide__illustration {
            top: 25%;
            left: 50%;
            width: 150px;
            transform: translate(-50%, -35%);
        }

        .store-slide__illustration i {
            font-size: 5rem;
        }

        .store-slide__caption {
            max-width: none;
            margin: 0 0 12px;
            text-align: center;
        }

        .store-slide__caption h1,
        .store-slide__caption h2 {
            font-size: clamp(1.8rem, 7vw, 2.4rem);
        }

        .store-slide__actions {
            justify-content: center;
        }

        .store-slide__button {
            min-height: 42px;
            padding: 9px 13px;
            font-size: .82rem;
        }

        .store-carousel .carousel-control-prev,
        .store-carousel .carousel-control-next {
            width: 12%;
        }

        .store-carousel .carousel-control-prev-icon,
        .store-carousel .carousel-control-next-icon {
            width: 32px;
            height: 32px;
        }

        .store-highlights {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .store-highlight {
            min-height: 78px;
            padding: 14px 16px;
        }

        .store-products {
            margin-top: 32px;
        }

        .store-products__heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .store-product-card h3,
        .store-product-card__description {
            min-height: 0;
        }
    }
</style>

<main class="store-home">
    <div id="carouselTienda" class="carousel slide store-carousel" data-ride="carousel" data-interval="6500">
        <div class="carousel-inner" role="listbox">
            <section class="carousel-item active">
                <div class="store-slide store-slide--welcome">
                    <div class="store-slide__badge">
                        <i class="mdi mdi-chip" aria-hidden="true"></i>
                        SISVENTAS · Tecnología y equipos
                    </div>
                    <div class="store-slide__illustration" aria-hidden="true">
                        <i class="mdi mdi-laptop"></i>
                    </div>
                    <div class="store-slide__caption">
                        <span>Potencia tu día a día</span>
                        <h1>Tecnología para tus ideas.</h1>
                        <p>Encuentra equipos y accesorios para estudiar, trabajar y disfrutar.</p>
                        <div class="store-slide__actions">
                            <a class="store-slide__button" href="<?= BASE_URL ?>/tienda/categorias">
                                Explorar categorías <i class="mdi mdi-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a class="store-slide__button store-slide__button--outline" href="<?= BASE_URL ?>/tienda/ofertas">
                                Ver ofertas
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <section class="carousel-item">
                <div class="store-slide store-slide--offers">
                    <div class="store-slide__badge">
                        <i class="mdi mdi-tag-heart-outline" aria-hidden="true"></i>
                        Promociones destacadas
                    </div>
                    <div class="store-slide__illustration" aria-hidden="true">
                        <i class="mdi mdi-headphones"></i>
                    </div>
                    <div class="store-slide__caption">
                        <span>Tu próximo upgrade</span>
                        <h2>Descubre nuestras ofertas.</h2>
                        <p>Revisa promociones en computadoras, audio y accesorios tecnológicos.</p>
                        <div class="store-slide__actions">
                            <a class="store-slide__button" href="<?= BASE_URL ?>/tienda/ofertas">
                                Explorar ofertas <i class="mdi mdi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <section class="carousel-item">
                <div class="store-slide store-slide--categories">
                    <div class="store-slide__badge">
                        <i class="mdi mdi-view-grid" aria-hidden="true"></i>
                        Todo en un solo lugar
                    </div>
                    <div class="store-slide__illustration" aria-hidden="true">
                        <i class="mdi mdi-view-grid"></i>
                    </div>
                    <div class="store-slide__caption">
                        <span>Encuentra lo que buscas</span>
                        <h2>Explora por categorías.</h2>
                        <p>Descubre equipos y accesorios organizados para encontrar lo que necesitas.</p>
                        <div class="store-slide__actions">
                            <a class="store-slide__button" href="<?= BASE_URL ?>/tienda/categorias">
                                Ver categorías <i class="mdi mdi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <a class="carousel-control-prev" href="#carouselTienda" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Anterior</span>
        </a>
        <a class="carousel-control-next" href="#carouselTienda" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Siguiente</span>
        </a>
    </div>

    <section class="store-highlights" aria-label="Explora la tienda">
        <a class="store-highlight store-highlight--link" href="<?= BASE_URL ?>/tienda/categorias">
            <span class="store-highlight__icon" aria-hidden="true"><i class="mdi mdi-laptop"></i></span>
            <span>
                <strong>Equipos y accesorios</strong>
                Explora las categorías de la tienda.
            </span>
        </a>
        <a class="store-highlight store-highlight--link" href="<?= BASE_URL ?>/tienda/ofertas">
            <span class="store-highlight__icon" aria-hidden="true"><i class="mdi mdi-tag-heart-outline"></i></span>
            <span>
                <strong>Ofertas tecnológicas</strong>
                Mira las promociones destacadas.
            </span>
        </a>
        <div class="store-highlight">
            <span class="store-highlight__icon" aria-hidden="true"><i class="mdi mdi-view-grid"></i></span>
            <span>
                <strong>Todo para tu setup</strong>
                Computación, audio y más tecnología.
            </span>
        </div>
    </section>

    <section class="store-products" aria-labelledby="store-products-title">
        <div class="store-products__heading">
            <div>
                <span class="store-products__eyebrow">Disponibles en la tienda</span>
                <h2 id="store-products-title">Productos registrados</h2>
                <p>Equipos y accesorios que puedes encontrar en SISVENTAS.</p>
            </div>
            <span class="store-products__count">
                <?= count($productos) ?> producto<?= count($productos) === 1 ? '' : 's' ?>
            </span>
        </div>

        <?php if (empty($productos)): ?>
            <div class="alert alert-info" role="status">Aún no hay productos activos registrados.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($productos as $producto): ?>
                    <div class="col-sm-6 col-xl-4 mb-4">
                        <article class="store-product-card">
                            <div class="store-product-card__visual" aria-hidden="true">
                                <span class="store-product-card__availability <?= (int) $producto['stock_actual'] > 0 ? '' : 'store-product-card__availability--empty' ?>">
                                    <?= (int) $producto['stock_actual'] > 0 ? 'Disponible' : 'Agotado' ?>
                                </span>
                                <i class="mdi mdi-chip"></i>
                            </div>
                            <div class="store-product-card__body">
                                <span class="store-product-card__category">
                                    <?= htmlspecialchars($producto['categoria_nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <h3><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p class="store-product-card__description">
                                    <?= htmlspecialchars(
                                        trim((string) ($producto['descripcion'] ?? '')) ?: 'Producto tecnológico para complementar tu equipo.',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </p>
                                <span class="store-product-card__sku">
                                    Código: <?= htmlspecialchars($producto['codigo_sku'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <div class="d-flex align-items-center justify-content-between">
                                    <strong class="store-product-card__price">
                                        S/ <?= number_format((float) $producto['precio_venta'], 2, '.', ',') ?>
                                    </strong>
                                    <span class="store-product-card__stock">
                                        <?= (int) $producto['stock_actual'] > 0
                                            ? 'Stock: ' . (int) $producto['stock_actual']
                                            : 'Sin stock' ?>
                                    </span>
                                </div>
                                <a class="store-product-card__category-link"
                                   href="<?= BASE_URL ?>/tienda/categorias/productos/<?= (int) $producto['categoria_id'] ?>">
                                    Ver categoría <i class="mdi mdi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
