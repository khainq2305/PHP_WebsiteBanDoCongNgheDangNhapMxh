<div class="container" style="margin: auto;">
    <div class="filter__products">
        <div class="filter__products__byStock">
            <span>Còn hàng</span>
            <label class="switch">
                <input type="checkbox">
                <span class="slider-btn"></span>
            </label>
        </div>
        <div class="filter__products__byDetail">
            <div class="filter__products__byDetail__brand">
                <span>Thương hiệu</span>
                <button class="chervon-down-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>
            <div class="filter__products__byDetail__category">
                <span>Loại sản phẩm</span>
                <button class="chervon-down-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>
            <div class="filter__products__byDetail__price">
                <span>Giá</span>
                <button class="chervon-down-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="filter__products__orderBy">
            <span>Sắp xếp</span>
            <button class="chervon-down-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
        </div>
    </div>
    <div class="row mt-5">
        <?php
        if (isset($result) && !empty($result)) :

            foreach ($result as $r) :
        ?>
                <div class="col-lg-3">
                    <div class="product__card">
                        <!-- onmouseover="imageHoverChange(this);"
                onmouseleave="imageDefaultChange(this)" -->
                        <figure class="product__card__img">
                            <img src="/public/uploads/<?= $r['image'] ?>" style="max-width: 340px; max-height: 340px; object-fit: cover;" alt="" class="product__card__img__product fade-animation">

                        </figure>
                        <div class="product__card__quickbuy">
                            <form action="/add-to-cart" method="post">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <input type="hidden" name="method" value="POST">">
                                <button class="btn btn-quickbuy btn__quickbuy-position" name="add-to-cart">+ Thêm nhanh</button>
                            </form>
                        </div>
                        <div class="product__card__info">
                            <span class="product__card__info__title"><?= $r['name'] ?></span>
                            <p class="product__slide__number__imgs__price">
                                <?php if ($r['reducedPrice'] == 0) : ?>
                                    <?= number_format($r['priceAfterSale']) ?>
                                <?php else : ?>
                                    <?= number_format($r['priceAfterSale']) ?>
                                    <span class="product__slide__number__imgs__price-sale" style="color: black;">
                                        <?= number_format($r['price']) ?>
                                    </span>
                                <?php endif; ?>
                            </p>

                        </div>
                    </div>
                </div>
            <?php
            endforeach;
            ?>



            <p>No Products available.</p>
        <?php
        endif;
        ?>

    </div>


</div>
<script src="./../../../../public/assets/js/products-list.js"></script>