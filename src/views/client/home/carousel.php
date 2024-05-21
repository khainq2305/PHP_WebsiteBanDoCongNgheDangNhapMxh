<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product-card</title>
    <link rel="stylesheet" href="../../../../public/styles/main.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<body>
    <section class="carousel-header">
        <div class="menu-responsive">
            <a href="" data-bs-toggle="offcanvas" data-bs-target="#responsive-menu" aria-controls="responsive-menu"
                style="width:22px">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </a>
        </div>
        <div class="logo-wrapper"><a href=""><img
                    src="./../../../../public/assets/images/logoImg/Modern_Creative_Technology_Logo_1.png"
                    class="logo"></a>
        </div>
        <ul class="menu">
            <li><a href="#" data-bs-toggle="offcanvas" data-bs-target="#product-off" aria-controls="product-off">Sản
                    phẩm <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                        class="w-5 h-5 chevron-down">
                        <path fill-rule="evenodd"
                            d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z"
                            clip-rule="evenodd" />
                    </svg>

                </a></li>
            <li><a href="#">Sản phẩm 2N</a></li>
            <li><a href="#">Dịch vụ</a></li>
            <li><a href="#">Tin tức</a></li>
            <li><a href="#">Tích điểm</a></li>
            <li><a href="#">Liên Hệ</a></li>
        </ul>
        <div class="icons">
            <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 icon-svg">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </a>
            <a href="#"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 fix-size icon-svg">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg></a>
            <a href="#"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6 fix-size icon-svg">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg></a>
        </div>
    </section>
    <section class="main-carousel">
        <div class="carousel-wrapper">
            <div class="carousel-wrapper__slide fade-animation">
                <img src="./../../../../public/assets/images/carousel-img/Yuki-aim-2024-glass-2800px.webp"
                    class="img-fluid">
                <div class="carousel-text">
                    <p>Bộ sưu tập limited</p>
                    <span>Lót chuột kính Yuki Aim 2024</span>
                    <a><button>Xem thêm</button></a>
                </div>
            </div>
            <div class="carousel-wrapper__slide fade-animation" style="display: none;">
                <img src="./../../../../public/assets/images/carousel-img/2800-1000-demon-slayer.webp"
                    class="img-fluid">
                <div class="carousel-text">
                    <p>Bộ sưu tập limited</p>
                    <span>Pulsar x Demon Slayer</span>
                    <a><button>Xem thêm</button></a>
                </div>
            </div>
            <div class="carousel-wrapper__slide fade-animation" style="display: none;">
                <img src="./../../../../public/assets/images/carousel-img/arbiter-polar-65-neo-tokyo-2800px.webp"
                    class="img-fluid">
                <div class="carousel-text">
                    <p>Bàn phím HE - Phiên bản Limited</p>
                    <span>Arbiter Studio Polar 65 Neo Tokyo</span>
                    <a><button>Xem thêm</button></a>
                </div>
            </div>
            <div class="carousel-wrapper__slide fade-animation" style="display: none;">
                <img src="./../../../../public/assets/images/carousel-img/DrunkDeer-PCX-banner-2800px.webp"
                    class="img-fluid">
                <div class="carousel-text" style="max-width: 780px;">
                    <p>Bộ sưu tập limited</p>
                    <span>DrunkDeer A75 & G65 & G60</span>
                    <a><button>Xem thêm</button></a>
                </div>
            </div>
            <div class="carousel-wrapper__slide fade-animation" style="display: none;">
                <img src="./../../../../public/assets/images/carousel-img/Finalmouse-ULX-2800-1000px.jpg"
                    class="img-fluid">
                <div class="carousel-text">
                    <p>Bộ sưu tập limited</p>
                    <span>Finalmouse UltralightX - 31 gram</span>
                    <a><button>Xem thêm</button></a>
                </div>
            </div>
            <div class="main-carousel-dots">
                <span class="dot active" onclick="currentSlide(1)"></span>
                <span class="dot" onclick="currentSlide(2)"></span>
                <span class="dot" onclick="currentSlide(3)"></span>
                <span class="dot" onclick="currentSlide(4)"></span>
                <span class="dot" onclick="currentSlide(5)"></span>
            </div>

        </div>
    </section>
    <div class="offcanvas offcanvas-start" data-bs-backdrop="menu" tabindex="-1" id="responsive-menu"
        aria-labelledby="staticBackdropLabel">
        <div class="offcanvas-header">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="offcanvas-inner">
                <a href="">Tài khoản</a>
                <a href="">Sản phẩm</a>
                <a href="">Dịch vụ</a>
                <a href="">Tin tức</a>
                <a href="">Tích điểm</a>
                <a href="">Liên hệ</a>
            </div>
        </div>
    </div>
    <div class="offcanvas offcanvas-start" data-bs-backdrop="product-off" tabindex="-1" id="product-off"
        aria-labelledby="staticBackdropLabel">
        <div class="offcanvas-header">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="offcanvas-inner">
                <a href="">In ra danh mục</a>
            </div>
        </div>
    </div>

    <script src="./../../../../public/assets/js/main-carousel.js"></script>
    <script src="./node_modules/bootstrap/dist/js/bootstrap.min.js"></script>