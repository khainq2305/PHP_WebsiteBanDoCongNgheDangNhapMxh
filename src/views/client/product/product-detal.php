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
                <?php if (!empty($result['thumbnail'])) : ?>
                    <button onclick="currentSlide(2)">
                        <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                    </button>
                <?php else : ?>
                    <button style="display: none;"></button>
                <?php endif; ?>
                <?php if (!empty($result['thumbnail2'])) : ?>
                    <button onclick="currentSlide(3)">
                        <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail2'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                    </button>
                <?php else : ?>
                    <button style="display: none;"></button>
                <?php endif; ?>
                <?php if (!empty($result['thumbnail3'])) : ?>
                    <button onclick="currentSlide(4)">
                        <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail3'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                    </button>
                <?php else : ?>
                    <button style="display: none;"></button>
                    <?php endif; ?><?php if (!empty($result['thumbnail4'])) : ?>
                    <button onclick="currentSlide(5)">
                        <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail4'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                    </button>
                <?php else : ?>
                    <button style="display: none;"></button>
                <?php endif; ?>
            </div>
            <div class="product__carousel-wrapper">
                <div style="display: block;" class="product__carousel-wrapper__slide">
                    <img src="/public/uploads/<?= $result['image'] ?>" alt="">
                </div>
                
                <div class="product__carousel-wrapper__slide">
                    <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                </div>

                <div class="product__carousel-wrapper__slide">
                <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail2'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                </div>
                <div class="product__carousel-wrapper__slide">
                <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail3'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                </div>
                <div class="product__carousel-wrapper__slide">
                <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail4'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                </div>
                <div class="product__carousel-wrapper__slide">
                <img src="/public/uploads/<?= htmlspecialchars($result['thumbnail5'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                </div>
            </div>

        </div>


        <div class="product__info">
            <div class="product__info__vendor"> <a href=""><?= $brand['brand_name'] ?></a> </div>
            <h4><?= $result['name'] ?></h4>
            <p class="product__info__text"><?= number_format($result['price']) ?></p>
            <hr>
            <p><?= $result['description'] ?></p>
            <!-- <p>Vaner Trigger là lót chuột cao cấp làm từ vật liệu Carbon Fiber, trọng lượng siêu nhẹ, siêu bền và bề mặt trơn mượt. Đây là mẫu lót chuột được thiết kế giúp nâng tầm khả năng kiểm soát, độ chính xác và cả tốc độ di chuột.</p> -->
            <p>Mô tả</p>
            <div class="product__info__ultext">
                <ul>
                    <li>Kích thước: <?= $result['weight'] ?> X <?= $result['height'] ?> X <?= $result['width'] ?></li>
                    <!-- <li>Chất liệu Carbon Fiber cao cấp.</li> -->
                    <!-- <li>Bề mặt vân Carbon Fiber thẩm mỹ cao.</li> -->
                    <!-- <li>Tốc độ cân bằng Speed-Control.</li> -->
                    <!-- <li>Trọng lượng siêu nhẹ</li> -->
                    <!-- <li>Độ ma sát thấp nhưng vẫn đảm bảo độ kiểm soát cao</li> -->
                </ul>
            </div>
            <!-- <h3>lý tưởng cho:</h3>
        <ul>
            <li>Game thủ competitive.</li>
            <li>Game thủ chuyên nghiệp yêu cầu độ chính xác và tốc độ cao.</li>
            <li>Người đam mê game đang tìm kiếm một lót chuột vừa đẹp, vừa bền.</li>
        </ul> -->
            <hr>
            <div class="product__info__buy">
                <!-- <p>Color:Red</p>
                <div class="product__info__buy__color">
                    <div class="product__info__buy__img">
                        <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123640226037.jpg?v=1677165123&width=700" alt="">
                    </div>
                    <div class="product__info__buy__img">
                        <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123640226037.jpg?v=1677165123&width=700" alt="">
                    </div>
                    <div class="product__info__buy__img">
                        <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123640226037.jpg?v=1677165123&width=700" alt="">
                    </div>
                </div> -->
                <p>Size:XXL</p>
                <ul class="product__info__buy__list">
                    <li class="mrl0">S</li>
                    <li>M</li>
                    <li>XL</li>
                    <li>XXL</li>
                </ul>
                <p>Số lượng:</p>
                <div class="product__info__buy__quantity">
                    <button onclick="decrementProduct()" class="product__info__buy__button-l">-</button>
                    <p id="quantityProduct">0</p>
                    <button onclick="incrementProduct()" class="product__info__buy__button-r">+</button>
                </div>
                <p>Chọn mua:</p>
                <button class="product__info__buy__button">Chọn mua</button>
            </div>
        </div>
</div>
<?php
    endif;
?>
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