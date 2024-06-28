<div class="container product2_titel">
    <h3 class="brand-title">Sản phẩm mới và sắp về</h3>
    <a href="?url=products" class="product2_titel_xt">Xem Thêm</a>
</div>

<div class="product">
    <div class="product__viewport">

        <div class="products__container">

            <?php

            if (isset($data) && !empty($data)) :
                foreach ($data as $r) :

            ?>
                    <div class="product__slide">
                        <div style="cursor:pointer" onclick="window.location.href='?url=product-detail-client&id=<?= $r['id'] ?>';" class="product__slide__image">
                            <img src="/public/uploads/<?= $r['image'];
                                                        ?>" alt="<?= $r['name']; ?>" width="100px" class="embla__slide__background">
                        </div>
                        <div class="product__slide__number">
                            <div>
                                <p class="product__slide__text"><?= $r['name'] ?></p>
                                <p class="product__slide__price"><?= $r['description'] ?></p>
                            </div>
                            <div class="product__slide__number__imgs">
                                <p class="product__slide__number__imgs__price" > <?= number_format($r['reducedPrice']) ?> <span class="product__slide__number__imgs__price-sale" style="color: black;  ">
                                        <?= number_format($r['price']) ?>
                                    </span> </p>
                                <form action="/add-to-cart" method="post" >
                                    <input type="hidden" name="method" value="POST">
                                    <input type="hidden" name="id" value="<?=$r['id']?>">
                                <button name="add-to-cart" style="cursor:pointer" onclick="window.location.href='?url=product-detail-client&id=<?= $r['id'] ?>';" class="product__slide__number__imgs__buy" >Mua ngay</button>

                                </form>
                                <!-- <div class="product__slide__number__img">
                            <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123613683957.jpg?v=1677164586&width=700"
                                alt="" class="product__slide__background__number__img">
                        </div>

                        <div class="product__slide__number__img">
                            <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123613683957.jpg?v=1677164586&width=700"
                                alt="" class="product__slide__background__number__img">
                        </div>

                        <div class="product__slide__number__img">
                            <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123613683957.jpg?v=1677164586&width=700"
                                alt="" class="product__slide__background__number__img">
                        </div> -->
                            </div>

                        </div>
                    </div>
                <?php
                endforeach;
            else :
                ?>
                <p>No products available.</p>
            <?php
            endif;
            ?>
        </div>
    </div>



    <div class="product__controls">
        <div class="product__progress">
            <div class="product__progress__bar" style="transform:translate3d(0%,0px,0px)"></div>
        </div>
        <div class="product__buttons">
            <button class="product__button product__button--prev" type="button" disabled="">
                <svg class="product__button__svg" viewBox="0 0 532 532">
                    <path fill="currentColor" d="M355.66 11.354c13.793-13.805 36.208-13.805 50.001 0 13.785 13.804 13.785 36.238 0 50.034L201.22 266l204.442 204.61c13.785 13.805 13.785 36.239 0 50.044-13.793 13.796-36.208 13.796-50.002 0a5994246.277 5994246.277 0 0 0-229.332-229.454 35.065 35.065 0 0 1-10.326-25.126c0-9.2 3.393-18.26 10.326-25.2C172.192 194.973 332.731 34.31 355.66 11.354Z">
                    </path>
                </svg>
            </button>
            <button class="product__button product__button--next" type="button" disabled="">
                <svg class="product__button__svg" viewBox="0 0 532 532">
                    <path fill="currentColor" d="M176.34 520.646c-13.793 13.805-36.208 13.805-50.001 0-13.785-13.804-13.785-36.238 0-50.034L330.78 266 126.34 61.391c-13.785-13.805-13.785-36.239 0-50.044 13.793-13.796 36.208-13.796 50.002 0 22.928 22.947 206.395 206.507 229.332 229.454a35.065 35.065 0 0 1 10.326 25.126c0 9.2-3.393 18.26-10.326 25.2-45.865 45.901-206.404 206.564-229.332 229.52Z">
                    </path>
                </svg>
            </button>
        </div>
    </div>
</div>

<script src="./public/assets/js/products.js"></script>