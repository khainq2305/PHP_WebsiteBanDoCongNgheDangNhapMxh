<div class="container related">
    <div class="related-title">
        <h1 class="related-title__item">
            Có thể bạn thích
        </h1>
    </div>
    <div class="related-cards">
        <?php
        if(!empty($getProduct)):
            foreach($getProduct as $r):
        ?>
        <div class="related-card">
            <div class="related-card__items">
                <div class="related-card__economize">
                    <span class="related-card__economize-title">
                        Tiết kiệm <?= number_format($r['reducedPrice']) ?>đ
                    </span>
                </div>
                <div class="related-card__img"  onclick="window.location.href='/product-detail/<?= $r['id'] ?>';" class="product__slide__image" >
                    <img src="/public/uploads/<?= $r['image']; ?>" alt="<?= $r['name']; ?>"
                        alt="" class="related-card__img-item" id="slide">

                </div>
                <div class="related-card__button">
                    <form action="/add-to-cart" method="post">
                        <input type="hidden" name="method" value="POST">
                        <input type="hidden" name="id" value="<?=$r['id']?>">
                        <button class="btn btn-quickbuy btn__quickbuy-position" name="add-to-cart">
                            + Thêm nhanh
                        </button>
                    </form>
                </div>
            </div>
            <div class="related-card__sub">
                <div class="related-card__sub-title">
                    <h3 class="related-card__sub-title__item">
                    <?= $r['name'] ?>
                    </h3>
                </div>
                <div class="related-card__sub-evaluate">
                    <span class="related-card__sub-evaluat-item">
                        5.0
                    </span>
                </div>
                <div class="related-card__sub-price">
                    <span class="related-card__sub-price__item">
                    <?= number_format($r['priceAfterSale']) ?>
                    </span>
                    <span class="related-card__sub-price__delete">
                    <?= number_format($r['price']) ?>
                    </span>
                </div>
            </div>
            <div class="related-card__subImgs">
                <div class="related-card__subImg">
                    <img src="/public/uploads/<?= $r['image']; ?>" alt="<?= $r['name']; ?>"
                        onclick="img('/public/uploads/<?= $r['image']?>')" alt="<?= $r['name'] ?>'"
                        alt="" name="img1" id="slide-img" class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src=""
                        onclick=""
                        alt="" name="img1" class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src=""
                        alt="" name="img1"
                        onclick=" img('')"
                        class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554435317.webp')"
                        class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554435317.webp')"
                        class="related-card__subImg-item">
                </div>


            </div>
        </div>
        <?php
            endforeach;
        endif;
        ?>
        <!-- <div class="related-card">
            <div class="related-card__hover">
                <div class="related-card__items">
                    <div class="related-card__economize">
                        <span class="related-card__economize-title">
                            Tiết kiệm 23.000đ
                        </span>
                    </div>
                    <div class="related-card__img">
                        <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/files/chu-t-khong-day-sieu-nh-lamzu-atlantis-mini-pro-h-tr-4khz-39169022820597.jpg?v=1694591024&width=400"
                            id="slide2" alt="" class="related-card__img-item">
                    </div>
                    <div class="related-card__button">
                        <a href="" class="related-card__button-item">
                            + Thêm nhanh
                        </a>
                    </div>
                </div>
            </div>
            <div class="related-card__sub">
                <div class="related-card__sub-title">
                    <h3 class="related-card__sub-title__item">
                        Chuột không dây Logitech G304 Lightspeed
                    </h3>
                </div>
                <div class="related-card__sub-price">
                    <span class="related-card__sub-price__item">
                        766.500₫
                    </span>
                    <span class="related-card__sub-price__delete">
                        789.000₫
                    </span>
                </div>
            </div>
            <div class="related-card__subImgs">
                <div class="related-card__subImg">
                    <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123641307381.jpg?v=1677165127&width=400"
                        onclick="img2('https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123641307381.jpg?v=1677165127&width=400')"
                        alt="" class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123612504309.jpg?v=1677164588&width=400"
                        onclick="img2('https://cdn.shopify.com/s/files/1/0636/9044/0949/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123612504309.jpg?v=1677164588&width=400')"
                        alt="" class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img2('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554435317.webp')"
                        class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img2('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554435317.webp')"
                        class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img2('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554435317.webp')"
                        class="related-card__subImg-item">
                </div>


            </div>
        </div> -->
        <!-- <div class="related-card">
            <div class="related-card__hover">
                <div class="related-card__items">
                    <div class="related-card__economize">
                        <span class="related-card__economize-title">
                            Tiết kiệm 23.000đ
                        </span>
                    </div>
                    <div class="related-card__img">
                        <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/files/chu-t-khong-day-sieu-nh-lamzu-atlantis-og-v2-h-tr-4khz-39157114110197.jpg?v=1686708177&width=400"
                            id="slide3" alt="" class="related-card__img-item">
                    </div>
                    <div class="related-card__button">
                        <a href="" class="related-card__button-item">
                            + Thêm nhanh
                        </a>
                    </div> -->
                <!-- </div>
            </div>
            <div class="related-card__sub">
                <div class="related-card__sub-title">
                    <h3 class="related-card__sub-title__item">
                        Chuột không dây Logitech G304 Lightspeed
                    </h3>
                </div>
                <div class="related-card__sub-price">
                    <span class="related-card__sub-price__item">
                        766.500₫
                    </span>
                    <span class="related-card__sub-price__delete">
                        789.000₫
                    </span>
                </div>
            </div> -->
            <!-- <div class="related-card__subImgs">
                <div class="related-card__subImg">
                    <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/files/ke-tay-cong-thai-h-c-deltahub-carpio-2-0-40389735186677.jpg?v=1712574884&width=400"
                        onclick="img3('https://cdn.shopify.com/s/files/1/0636/9044/0949/files/ke-tay-cong-thai-h-c-deltahub-carpio-2-0-40389735186677.jpg?v=1712574884&width=400')"
                        alt="" class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/files/lot-chu-t-lethal-gaming-gear-saturn-boardzy-zebra-version-40219353121013.jpg?v=1710832827&width=400"
                        onclick="img3('https://cdn.shopify.com/s/files/1/0636/9044/0949/files/lot-chu-t-lethal-gaming-gear-saturn-boardzy-zebra-version-40219353121013.jpg?v=1710832827&width=400')"
                        alt="" class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img3('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554435317.webp')"
                        class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img3('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554435317.webp')"
                        class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img3('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554435317.webp')"
                        class="related-card__subImg-item">
                </div>


            </div>
        </div>
        <div class="related-card">
            <div class="related-card__hover">
                <div class="related-card__items">
                    <div class="related-card__economize">
                        <span class="related-card__economize-title">
                            Tiết kiệm 23.000đ
                        </span>
                    </div>
                    <div class="related-card__img">
                        <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/products/b-grip-tape-corepad-soft-grips-logitech-g-pro-x-superlight-38179528605941.jpg?v=1677231962&width=400"
                            id="slide4" alt="" class="related-card__img-item">
                    </div>
                    <div class="related-card__button">
                        <a href="" class="related-card__button-item">
                            + Thêm nhanh
                        </a>
                    </div>
                </div>
            </div>
            <div class="related-card__sub">
                <div class="related-card__sub-title">
                    <h3 class="related-card__sub-title__item">
                        Chuột không dây Logitech G304 Lightspeed
                    </h3>
                </div>
                <div class="related-card__sub-price">
                    <span class="related-card__sub-price__item">
                        766.500₫
                    </span>
                    <span class="related-card__sub-price__delete">
                        789.000₫
                    </span>
                </div>
            </div>

            <div class="related-card__subImgs">
                <div class="related-card__subImg">
                    <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/products/b-grip-tape-corepad-soft-grips-logitech-g-pro-x-superlight-38179531522293.jpg?v=1677231978&width=400"
                        onclick="img4('https://cdn.shopify.com/s/files/1/0636/9044/0949/products/b-grip-tape-corepad-soft-grips-logitech-g-pro-x-superlight-38179531522293.jpg?v=1677231978&width=400')"
                        alt="" class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/products/2-b-feet-chu-t-ptfe-corepad-skatez-pro-logitech-g-pro-x-superlight-wireless-38455576297717.jpg?v=1677262161&width=400"
                        onclick="img4('https://cdn.shopify.com/s/files/1/0636/9044/0949/products/2-b-feet-chu-t-ptfe-corepad-skatez-pro-logitech-g-pro-x-superlight-wireless-38455576297717.jpg?v=1677262161&width=400')"
                        alt="" class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="https://cdn.shopify.com/s/files/1/0636/9044/0949/files/feet-chu-t-pulsar-superglide-2-logitech-g-pro-x-superlight-2-39504350511349.jpg?v=1697528684&width=400"
                        alt=""
                        onclick="img4('https://cdn.shopify.com/s/files/1/0636/9044/0949/files/feet-chu-t-pulsar-superglide-2-logitech-g-pro-x-superlight-2-39504350511349.jpg?v=1697528684&width=400')"
                        class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img4('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554533621.webp')"
                        class="related-card__subImg-item">
                </div>
                <div class="related-card__subImg">
                    <img src="" alt=""
                        onclick="img4('./img/chu-t-khong-day-logitech-mx-master-3s-wireless-37779554533621.webp')"
                        class="related-card__subImg-item">
                </div>
            </div>

        </div>
    </div>
</div>
<script src="../../../../public/assets/js/releated-product.js"></script>