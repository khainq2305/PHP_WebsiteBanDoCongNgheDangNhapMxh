<style>
    .active_product {
        background-color: #404040;
        color: aliceblue;
    }
</style>

<div class="product-detal__container">
    <?php if ($result) : ?>
        <div class="product__carousel">
            <div class="product__main-carousel-ids">
                <button onclick="currentSlide(1)">
                    <img src="/public/uploads/<?= htmlspecialchars($result['image'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                </button>
                <?php
                $thumbnails = json_decode($result['thumbnail'], true);
                if (!empty($thumbnails) && is_array($thumbnails)) :
                    foreach ($thumbnails as $index => $thumbnail) :
                ?>
                        <button onclick="currentSlide(<?= $index + 2 ?>)">
                            <img src="/public/uploads/<?= htmlspecialchars($thumbnail, ENT_QUOTES, 'UTF-8') ?>" alt="">
                        </button>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
            <div class="product__carousel-wrapper">
                <div style="display: block;" class="product__carousel-wrapper__slide">
                    <img src="/public/uploads/<?= htmlspecialchars($result['image'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                </div>
                <?php
                if (!empty($thumbnails) && is_array($thumbnails)) :
                    foreach ($thumbnails as $thumbnail) :
                ?>
                        <div class="product__carousel-wrapper__slide">
                            <img src="/public/uploads/<?= htmlspecialchars($thumbnail, ENT_QUOTES, 'UTF-8') ?>" alt="">
                        </div>
                <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
        <div class="product__info">
            <div class="product__info__vendor"><a href=""><?= htmlspecialchars($brand['brand_name'], ENT_QUOTES, 'UTF-8') ?></a></div>
            <h4><?= htmlspecialchars($result['name'], ENT_QUOTES, 'UTF-8') ?></h4>
            <p class="product__info__text"><?= number_format($result['priceAfterSale']) ?>

                <?php
                if ($result['discountRate'] != 0) :
                ?>
                    <span class="related-card__sub-price__delete" style="color: black;">
                        <?= number_format($result['price']) ?>
                    </span>
                <?php
                endif;
                ?>
            </p>
            <hr>
            <p><?= htmlspecialchars($result['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <p>Mô tả</p>
            <div class="product__info__ultext">
                <ul>
                    <li>Kích thước: <?= htmlspecialchars($result['weight'], ENT_QUOTES, 'UTF-8') ?> X <?= htmlspecialchars($result['height'], ENT_QUOTES, 'UTF-8') ?> X <?= htmlspecialchars($result['width'], ENT_QUOTES, 'UTF-8') ?></li>
                </ul>
            </div>
            <hr>
            <div class="product__info__buy">
                <p>Size:XXL</p>
                <ul class="product__info__buy__list">
                    <li class="mrl0">S</li>
                    <li>M</li>
                    <li>XL</li>
                    <li>XXL</li>
                </ul>
                <p>Số lượng:</p>
                <form action="/add-to-cart" method="post">
                    <input type="hidden" name="id" value="<?=$result['id']?>">
                    <input type="hidden" name="method" value="POST">
                <div class="product__info__buy__quantity">
                    <button onclick="decrementProduct()" class="product__info__buy__button-l">-</button>
                    <p id="quantityProduct">0</p>
                    <button onclick="incrementProduct()" class="product__info__buy__button-r">+</button>
                </div>
                <p>Chọn mua:</p>
                <button class="product__info__buy__button" name="add-to-cart">Chọn mua</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>


<script>
    const listap = document.querySelectorAll(".product__info__buy__list li");
    listap.forEach((li) => {
        li.addEventListener("click", function() {
            listap.forEach(li2 => {
                li2.classList.remove("active_product");
            });
            li.classList.add("active_product");
        });
    });

    let value = 0;
    
    function incrementProduct() {
        value++;
        document.getElementById('quantityProduct').innerText = value;
    }

    function decrementProduct() {


        if (value > 0) {
            value--;
            document.getElementById('quantityProduct').innerText = value;
        }
    }
</script>


<script src="./../../../../../public/assets/js/product.js"></script>