<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bee Technova</title>
    <link rel="stylesheet" href="./public/styles/main.css">
    <link rel="icon" type="image/x-icon" href="./public/assets/images/logoImg/Modern_Creative_Technology_Logo_1.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/embla-carousel/embla-carousel.umd.js"></script>
</head>

<body>
    <div class="marquee-container">
        <div class="marquee-content">
            <ul id="marquee-list">
                <li>Bảo hành nhanh chóng</li>
                <li>Miễn phí giao hàng đơn từ 1.000.000đ</li>
                <li>MIễn phí quẹt thẻ</li>
                <li>Hỗ trợ trả góp 0%</li>
            </ul>
            <ul id="marquee-list-clone">
                <li>Bảo hành nhanh chóng</li>
                <li>Miễn phí giao hàng đơn từ 1.000.000đ</li>
                <li>MIễn phí quẹt thẻ</li>
                <li>Hỗ trợ trả góp 0%</li>
            </ul>
        </div>
    </div>
    <header class="header-main">
        <section class="header">
            <div class="header__responsive">
                <a href="#" data-bs-toggle="offcanvas" data-bs-target="#responsive-header" aria-controls="responsive-header">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </a>
            </div>
            <div class="header__logo">
                <a href="?url=home">
                    <img class="logo-img" src="./public/assets/images/logoImg/Modern_Creative_Technology_Logo_1.png" alt="">
                </a>
            </div>
            <nav class="header__navbar">
                <ul>
                    <li>
                        <a href="#" data-bs-toggle="offcanvas" data-bs-target="#product-off" aria-controls="product-off">
                            Sản phẩm
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="?url=product2n">
                            Sản phẩm 2N
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            Dịch vụ
                        </a>
                    </li>


                    <li>
                        <a href="?url=contact">
                            Liên hệ
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="header__icon">
                <a href="#" data-bs-toggle="offcanvas" data-bs-target="#searchOffCanvas" aria-controls="searchCanvas">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </a>
                <?php if (isset($_SESSION['User']['id'])): ?>
                    <a href="?url=profile&id=<?php echo $_SESSION['User']['id']; ?>" data-toggle="modal" data-target="#loginModal">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </a>
                <?php else: ?>
                    <a href="?url=login" data-toggle="modal" data-target="#loginModal">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </a>
                <?php endif; ?>
                <a class="header__icon-cart" data-bs-toggle="offcanvas" data-bs-target="#cartOffCanvas" aria-controls="cartOffCanvas">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </a>
            </div>
        </section>
    </header>
    <div class="offcanvas offcanvas-start" data-bs-backdrop="menu" tabindex="-1" id="responsive-menu" aria-labelledby="staticBackdropLabel">
        <div class="offcanvas-header">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="offcanvas-inner">
                <a href="<?= isset($_SESSION['User']) === true ? '?url=my-account' : '?url=login' ?>">Tài khoản</a>
                <a href="">Sản phẩm</a>
                <a href="">Dịch vụ</a>
                <a href="">Liên hệ</a>
            </div>
        </div>
    </div>
    <div class="offcanvas offcanvas-start" data-bs-backdrop="product-off" tabindex="-1" id="product-off" aria-labelledby="staticBackdropLabel">
        <div class="offcanvas-header">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <?php
        include 'src/views/client/products/category-offcanvas.php';
        ?>
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffCanvas" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasRightLabel">Giỏ Hàng</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            ...
        </div>
    </div>
    <div class="offcanvas offcanvas-end searchOffCanvas__main" tabindex="-1" id="searchOffCanvas" aria-labelledby="offcanvasRightLabel" style="width: 600px;">
        <div class="offcanvas-header">
            <form class="searchOffCanvas__form" action="?url=search" method="post">
                <input class="searchOffCanvas" type="text" placeholder="Tìm kiếm" name="search">
                <button type="submit"></button>
            </form>




            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">




        </div>
    </div>