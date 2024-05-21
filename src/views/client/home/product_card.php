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
    <div class="container container-md">
        <div class="carousel">
            <!-- #region carousel content -->
            <div class="carousel__content swiper" id="product-carousel">
                <div class="carousel__wrapper swiper-wrapper">
                    <?php
                    for ($i = 0; $i <= 10; $i++) {
                        echo '<div class="swiper-slide">
                        <div class="product-card">
                            <img src="https://i.pinimg.com/564x/b0/6e/37/b06e37dce9d303b27d1cf1b054858e51.jpg" alt="" class="product-card__thumbnail">

                            <div class="product-card__content">
                                <h6 class="product-card__title">
                                    Lorem, ipsum dolor.
                                </h6>
                            </div>
                                </div>
                            </div>';
                    }
                    ?>
                </div>
            </div>
            <!-- #endregion -->

            <!-- #region actions -->
            <div class="carousel__pagination" id="product-carousel-pagination"></div>
            <div class="carousel__actions">
                <div class="carousel__action carousel__action--prev">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </div>
                <div class="carousel__action carousel__action--next">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </div>
            </div>
            <!-- #endregion -->
        </div>
    </div>

    <script script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js">
    </script>

    <script>
        new Swiper("#product-carousel", {
            pagination: {
                el: "#product-carousel-pagination",
                type: "progressbar",
            },
            navigation: {
                nextEl: ".carousel__action--next",
                prevEl: ".carousel__action--prev"
            },
            slidesPerView: 3.25,
            spaceBetween: 10
        })
    </script>
</body>

</html>