<?php
include './src/views/client/include/header.php';
?>
<div class="cart-container">
    <div class="cart">
        <h1 class="cart__title">Giỏ hàng</h1>
        <p class="cart__subtitle">Bạn được giao hàng miễn phí!</p>

        <div class="cart__content">
            <div class="cart__products">
                <div class="cart__header">
                    <span class="cart__header--product">Sản phẩm</span>
                    <span class="cart__header--quantity">Số lượng</span>
                    <span class="cart__header--total">Tổng</span>
                </div>
                <table class="cart__table">
                    <tr class="cart__product">
                        <td>
                            <img class="cart__product-image" src="../../../../public/assets/images/Ban-phim-co.jpg"
                                alt="Chuột không dây siêu nhẹ Lamzu Atlantis Mini Pro - Hỗ trợ 4KHz">
                        </td>
                        <td>
                            <div class="cart__product-details">
                                <h2 class="cart__product-name">Chuột không dây siêu nhẹ Lamzu Atlantis Mini Pro - Hỗ trợ
                                    4KHz</h2>
                                <p class="cart__product-price">2.750.000₫</p>
                                <p class="cart__product-description">Black (đi kèm receiver 4KHz)</p>
                            </div>
                        </td>
                        <td>
                            <input class="cart__product-quantity" type="text" value="1">
                        </td>
                        <td>
                            <p class="cart__product-total">2.750.000₫</p>
                        </td>
                    </tr>
                    <tr class="cart__product">
                        <td>
                            <img class="cart__product-image" src="../../../../public/assets/images/Ban-phim-co.jpg"
                                alt="Chuột không dây siêu nhẹ Lamzu Atlantis Mini Pro - Hỗ trợ 4KHz">
                        </td>
                        <td>
                            <div class="cart__product-details">
                                <h2 class="cart__product-name">Chuột không dây siêu nhẹ Lamzu Atlantis Mini Pro - Hỗ trợ
                                    4KHz</h2>
                                <p class="cart__product-price">2.750.000₫</p>
                                <p class="cart__product-description">Black (đi kèm receiver 4KHz)</p>
                            </div>
                        </td>
                        <td>
                            <input class="cart__product-quantity" type="text" value="1">
                        </td>
                        <td>
                            <p class="cart__product-total">2.750.000₫</p>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="cart__summary">
                <div class="cart__summary-details">
                    <div class="cart__summary-item">
                        <span class="cart__summary-label">Tổng phụ</span>
                        <span class="cart__summary-price">2.750.000₫</span>
                    </div>
                    <div class="cart__summary-item">
                        <h3 class="cart__summary-total">Tổng
                            <span class="cart__summary-amount">2.750.000 VND</span>
                        </h3>
                    </div>
                    <p class="cart__summary-note">Đã bao gồm thuế; Phí ship sẽ được tính khi thanh toán</p>
                </div>
                <textarea class="cart__summary-remarks" placeholder="Ghi chú"></textarea>
                <button class="cart__summary-button"><i class="fa-solid fa-lock"></i>Thanh toán</button>
            </div>
        </div>
    </div>
</div>
<?php
include './src/views/client/include/rating-footer.php';
?>
<?php
include './src/views/client/include/footer.php';
?>