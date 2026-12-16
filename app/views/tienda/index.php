<?php require __DIR__ . '/../layouts/header.php'; ?>
<style>
    .store-carousel {
        max-width: 800px;
        margin: 18px auto 30px;
        overflow: hidden;
        border: 1px solid rgba(75, 105, 80, .12);
        border-radius: 16px;
        box-shadow: 0 14px 34px rgba(48, 73, 52, .14);
    }

    .store-carousel .carousel-inner {
        border-radius: inherit;
    }

    .store-carousel .carousel-item {
        height: auto;
        min-height: 320px;
        max-height: 533px;
        aspect-ratio: 800 / 533;
        overflow: hidden;
    }

    .store-slide {
        position: relative;
        display: flex;
        height: 100%;
        align-items: flex-start;
        padding: clamp(24px, 4vw, 42px);
        overflow: hidden;
    }

    .store-slide::before,
    .store-slide::after {
        position: absolute;
        content: "";
        border: 1px solid rgba(255, 255, 255, .46);
        border-radius: 50%;
        pointer-events: none;
    }

    .store-slide::before {
        top: -25%;
        left: 10%;
        width: 58%;
        aspect-ratio: 1;
        background: rgba(255, 255, 255, .16);
    }

    .store-slide::after {
        right: -14%;
        bottom: -48%;
        width: 66%;
        aspect-ratio: 1;
        background: rgba(255, 255, 255, .18);
    }

    .store-slide--welcome {
        background: linear-gradient(135deg, #dcefe1 0%, #b8d9bf 100%);
        color: #284934;
    }

    .store-slide--offers {
        background: linear-gradient(135deg, #fbf0d7 0%, #e8ce91 100%);
        color: #584725;
    }

    .store-slide--categories {
        background: linear-gradient(135deg, #e8e5f3 0%, #c9c4e0 100%);
        color: #393653;
    }

    .store-slide__badge {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border: 1px solid rgba(255, 255, 255, .62);
        border-radius: 999px;
        background: rgba(255, 255, 255, .58);
        color: inherit;
        font-size: .73rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .store-slide__illustration {
        position: absolute;
        top: 25%;
        left: 17%;
        z-index: 1;
        display: grid;
        width: clamp(145px, 22vw, 210px);
        aspect-ratio: 1;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .72);
        border-radius: 50%;
        background: rgba(255, 255, 255, .47);
        box-shadow: 0 16px 36px rgba(48, 73, 52, .10), inset 0 0 25px rgba(255, 255, 255, .42);
    }

    .store-slide__illustration i {
        color: rgba(45, 80, 53, .78);
        font-size: clamp(4.5rem, 10vw, 7rem);
    }

    .store-slide--offers .store-slide__illustration i {
        color: rgba(145, 105, 37, .82);
    }

    .store-slide--categories .store-slide__illustration i {
        color: rgba(83, 75, 128, .82);
    }

    .store-slide__caption {
        position: absolute;
        right: 8%;
        bottom: 9%;
        z-index: 2;
        max-width: 52%;
        text-align: right;
    }

    .store-slide__caption span {
        display: block;
        margin-bottom: 7px;
        color: inherit;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .12em;
        opacity: .78;
        text-transform: uppercase;
    }

    .store-slide__caption h3 {
        margin: 0 0 8px;
        color: inherit;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 800;
        letter-spacing: -.035em;
    }

    .store-slide__caption p {
        margin: 0;
        color: inherit;
        font-size: clamp(.88rem, 1.5vw, 1rem);
        line-height: 1.55;
        opacity: .86;
    }

    .store-carousel .carousel-control-prev,
    .store-carousel .carousel-control-next {
        z-index: 3;
        width: 11%;
        opacity: 1;
    }

    .store-carousel .carousel-control-prev-icon,
    .store-carousel .carousel-control-next-icon {
        width: 42px;
        height: 42px;
        border: 1px solid rgba(255, 255, 255, .72);
        border-radius: 50%;
        background-color: rgba(42, 67, 47, .55);
        background-size: 45%;
        box-shadow: 0 5px 14px rgba(30, 45, 32, .16);
    }

    @media (max-width: 575.98px) {
        .store-carousel {
            margin-top: 6px;
            border-radius: 13px;
        }

        .store-carousel .carousel-item {
            height: 360px;
            min-height: 0;
            max-height: none;
            aspect-ratio: auto;
        }

        .store-slide {
            padding: 22px;
        }

        .store-slide__illustration {
            top: 22%;
            left: 50%;
            width: 142px;
            transform: translateX(-50%);
        }

        .store-slide__illustration i {
            font-size: 4.7rem;
        }

        .store-slide__caption {
            right: 22px;
            bottom: 24px;
            left: 22px;
            max-width: none;
            text-align: center;
        }

        .store-slide__caption h3 {
            font-size: 1.45rem;
        }

        .store-slide__caption p {
            font-size: .88rem;
        }

        .store-carousel .carousel-control-prev,
        .store-carousel .carousel-control-next {
            width: 15%;
        }

        .store-carousel .carousel-control-prev-icon,
        .store-carousel .carousel-control-next-icon {
            width: 34px;
            height: 34px;
        }
    }
</style>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <div id="carouselTienda" class="carousel slide store-carousel" data-ride="carousel" data-interval="6500">
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <div class="store-slide store-slide--welcome">
                        <div class="store-slide__badge">
                            <i class="mdi mdi-store" aria-hidden="true"></i>
                            SIGI · Sistema de tienda
                        </div>
                        <div class="store-slide__illustration" aria-hidden="true">
                            <i class="mdi mdi-store"></i>
                        </div>
                        <div class="store-slide__caption">
                            <span>Bienvenido</span>
                            <h3>Explora tu tienda</h3>
                            <p>Encuentra categorías y novedades de forma sencilla.</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="store-slide store-slide--offers">
                        <div class="store-slide__badge">
                            <i class="mdi mdi-tag-heart-outline" aria-hidden="true"></i>
                            Novedades para ti
                        </div>
                        <div class="store-slide__illustration" aria-hidden="true">
                            <i class="mdi mdi-tag-heart-outline"></i>
                        </div>
                        <div class="store-slide__caption">
                            <span>Descubre</span>
                            <h3>Ofertas destacadas</h3>
                            <p>Revisa las promociones y novedades disponibles.</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="store-slide store-slide--categories">
                        <div class="store-slide__badge">
                            <i class="mdi mdi-view-grid" aria-hidden="true"></i>
                            Todo más ordenado
                        </div>
                        <div class="store-slide__illustration" aria-hidden="true">
                            <i class="mdi mdi-view-grid"></i>
                        </div>
                        <div class="store-slide__caption">
                            <span>Encuentra lo que buscas</span>
                            <h3>Categorías claras</h3>
                            <p>Explora los productos organizados en un solo lugar.</p>
                        </div>
                    </div>
                </div>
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
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
