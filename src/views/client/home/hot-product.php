<div class="container product2_titel">
    <h3 class="brand-title">Sản phẩm mới và sắp về</h3>
    <a href="#" class="product2_titel_xt">Xem Thêm</a>
</div>

<div class="embla  embla1">
    <div class="embla__viewport">
        <div class="embla__container">
            <<?php
                if (isset($data) && is_array($data) && count($data) > 0) {
                    $totalProducts = count($data);
                    $numProductsToShow = min($totalProducts, 8);
                    $randomKeys = array_rand($data, $numProductsToShow);
                    if ($numProductsToShow == 1) {
                        $randomKeys = [$randomKeys];
                    }
                    foreach ($randomKeys as $key) :
                        $r = $data[$key];
                ?> <div class="embla__slide" style="cursor:pointer" onclick="window.location.href='/product-detail/<?= $r['id'] ?>';">
                <img src="/public/uploads/<?= $r['image']; ?>" alt="<?= $r['name']; ?>" width="100px" class="embla__slide__background">

                <div class="embla__slide__number">
                    <span class="embla__slide__text clamp-text"><?= $r['name'] ?><span class="embla__slide__text-arrow"> <i class="fa-solid fa-angle-right baa"></i> </span>
                    </span>
                </div>
        </div>
    <?php
                    endforeach;
                } else {
    ?>
    <tr>
        <td colspan="10" style="text-align: center;">No products available.</td>
    </tr>
<?php
                }
?>

    </div>
</div>

<div class="embla__controls">
    <div class="embla__progress">
        <div class="embla__progress__bar" style="transform:translate3d(0%,0px,0px)"></div>
    </div>
    <div class="embla__buttons">
        <button class="embla__button embla__button--prev" type="button" disabled="">
            <svg class="embla__button__svg" viewBox="0 0 532 532">
                <path fill="currentColor" d="M355.66 11.354c13.793-13.805 36.208-13.805 50.001 0 13.785 13.804 13.785 36.238 0 50.034L201.22 266l204.442 204.61c13.785 13.805 13.785 36.239 0 50.044-13.793 13.796-36.208 13.796-50.002 0a5994246.277 5994246.277 0 0 0-229.332-229.454 35.065 35.065 0 0 1-10.326-25.126c0-9.2 3.393-18.26 10.326-25.2C172.192 194.973 332.731 34.31 355.66 11.354Z">
                </path>
            </svg></button><button class="embla__button embla__button--next" type="button" disabled="">
            <svg class="embla__button__svg" viewBox="0 0 532 532">
                <path fill="currentColor" d="M176.34 520.646c-13.793 13.805-36.208 13.805-50.001 0-13.785-13.804-13.785-36.238 0-50.034L330.78 266 126.34 61.391c-13.785-13.805-13.785-36.239 0-50.044 13.793-13.796 36.208-13.796 50.002 0 22.928 22.947 206.395 206.507 229.332 229.454a35.065 35.065 0 0 1 10.326 25.126c0 9.2-3.393 18.26-10.326 25.2-45.865 45.901-206.404 206.564-229.332 229.52Z">
                </path>
            </svg>
        </button>
    </div>
</div>

</div>


<script src="./public/assets/js/hot-products.js"></script>