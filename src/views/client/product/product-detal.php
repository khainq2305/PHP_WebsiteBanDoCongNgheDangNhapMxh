<div class="product-detal__container">
    <div class="product__carousel">
        <!-- <div class="product__main-carousel-ids">
            <button onclick="currentSlide(1)">
                <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123612504309.jpg?v=1677164588&width=800" alt="">
            </button>
            <button onclick="currentSlide(2)"> <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123640226037.jpg?v=1677165123&width=700" alt="">
            </button>
            <button onclick="currentSlide(3)"> <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123641274613.jpg?v=1677165129&width=800" alt="">
            </button>
            <button onclick="currentSlide(4)"> <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123632001269.jpg?v=1677164768&width=800" alt="">
            </button>
            <button onclick="currentSlide(5)"> <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123641405685.jpg?v=1677164582&width=800" alt="">
            </button>
        </div> -->
        <div class="product__carousel-wrapper">
            <div style="display: block;" class="product__carousel-wrapper__slide">
                <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123612504309.jpg?v=1677164588&width=800" alt="">
            </div>
            <div class="product__carousel-wrapper__slide">
                <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123640226037.jpg?v=1677165123&width=700" alt="">
            </div>

            <div class="product__carousel-wrapper__slide">
                <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123641274613.jpg?v=1677165129&width=800" alt="">
            </div>
            <div class="product__carousel-wrapper__slide">
                <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123632001269.jpg?v=1677164768&width=800" alt="">
            </div>
            <div class="product__carousel-wrapper__slide">
                <img src="https://www.phongcachxanh.vn/cdn/shop/products/lot-chu-t-pulsar-paracontrol-v2-medium-speed-s-d-n-xxl-size-m-i-38123641405685.jpg?v=1677164582&width=800" alt="">
            </div>
        </div>

    </div>

    <?php if ($result) : ?>
        <div class="product__info">
            <div class="product__info__vendor"> <a href="">Bee technova</a> </div>
            <h4><?= $result['name'] ?></h4>
            <p class="product__info__text"><?= $result['price'] ?></p>
            <hr>
            <p>Tặng 1 Arm Sleeve Vancer size 3XL trong hộp lót chuột.</p>
            <p>Vaner Trigger là lót chuột cao cấp làm từ vật liệu Carbon Fiber, trọng lượng siêu nhẹ, siêu bền và bề mặt trơn mượt. Đây là mẫu lót chuột được thiết kế giúp nâng tầm khả năng kiểm soát, độ chính xác và cả tốc độ di chuột.</p>
            <div class="product__info__ultext">
                <ul>
                    <li>Kích thước: <?= $result['weight'] ?> X <?= $result['height'] ?> X <?= $result['width'] ?></li>
                    <li>Chất liệu Carbon Fiber cao cấp.</li>
                    <li>Bề mặt vân Carbon Fiber thẩm mỹ cao.</li>
                    <li>Tốc độ cân bằng Speed-Control.</li>
                    <li>Trọng lượng siêu nhẹ</li>
                    <li>Độ ma sát thấp nhưng vẫn đảm bảo độ kiểm soát cao</li>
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
                <p>Color:Red</p>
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
                </div>
                <p>Size:XXL</p>
                <ul class="product__info__buy__list">
                    <li class="mrl0">S</li>
                    <li>M</li>
                    <li>XL</li>
                    <li>XXL</li>
                </ul>
                <p>Số lượng:</p>
                <div class="product__info__buy__quantity">
                    <button class="product__info__buy__button-l">-</button>
                    <p>1</p>
                    <button class="product__info__buy__button-r">+</button>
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
                li2.classList.remove("active");
            });
            li.classList.add("active");
        });
    });
</script>


<script src="./../../../../../public/assets/js/product.js"></script>