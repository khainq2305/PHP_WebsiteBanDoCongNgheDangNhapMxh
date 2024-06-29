<?php
include './src/views/client/include/header.php';
?>
<div class="cart-container">
    <div class="cart">
        <h1 class="cart__title">Giỏ hàng</h1>
        <form action="/delete-all-cart" method="post">
            <input type="hidden" name="method" value="POST">
            <button class="cart__content__fix" name="delete-cart" onclick="return confirm('Bạn chắc chứ?')">Xóa toàn bộ sản phẩm</button>
        </form>
        <?php
        if (isset($_SESSION['cart']['error'])) :
        ?>
            <div class="alert alert-danger" style="text-align: center;" role="alert">
                <?= $_SESSION['cart']['error'] ?>
            </div>
        <?php
            unset($_SESSION['cart']['error']);
        endif;
        ?>
        <h3 style="text-align: center; margin-top: 30px;">Giỏ hàng</h3>
        <p class="cart__subtitle">Bạn được giao hàng miễn phí!</p>

        <div class="cart__content">
            <div class="cart__products">
                <div class="cart__header">
                    <span class="cart__header-blank" style="font-weight: bold">Hình ảnh</span>
                    <span class="cart__header-product">Sản phẩm</span>
                    <span class="cart__header-quantity">Số lượng</span>
                    <span class="cart__header-total">Tổng</span>
                </div>
                <table class="cart__table">
                    <?php
                    $total_price = 0;
                    if (isset($result) && $result != false) :
                        foreach ($cart_data as $cart) :
                            $unit_price = $cart['quantity'] * $cart['data']['priceAfterSale'];
                            $total_price += $unit_price;
                    ?>
                            <tr class="cart__product">
                                <td style="width: 15%;" >
                                    <img class="cart__product-image" src="./public/uploads/<?= $cart['data']['image'] ?>" alt="Chuột không dây siêu nhẹ Lamzu Atlantis Mini Pro - Hỗ trợ 4KHz">
                                </td>

                                <td style="width: 55%; ">
                                    <div class="cart__product-details">
                                        <h2 class="cart__product-name"><?= $cart['data']['name'] ?></h2>
                                        <p class="cart__product-price"><?= number_format($cart['data']['priceAfterSale']) ?></p>
                                        <p class="cart__product-description clamp-text"><?= $cart['data']['description'] ?></p>
                                    </div>
                                </td>
                                <td style="width: 15%;">
                                    <form action="/update-cart" method="post" class="quantity-form">
                                        <input type="hidden" name="method" value="POST">
                                        <input type="hidden" name="id" value="<?= $cart['data']['id'] ?>">
                                        <input class="cart__product-quantity" type="text" name="quantity" value="<?= $cart['quantity'] ?>" onchange="this.form.submit()">
                                        <input type="hidden" name="update-cart-item">
                                    </form>
                                    <form action="/delete-cart-item" method="post" class="delete-form">
                                        <input type="hidden" name="id" value="<?= $cart['data']['id'] ?>">
                                        <input type="hidden" name="method" value="POST">
                                        <button name="delete-cart-item" onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này ra khỏi giỏ hàng chứ?')">
                                            <svg class="cart__content__fix1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </button>

                                    </form>

                                </td>
                                <td class="price" style="width: 15%;">
                                    <p class="cart__product-total"><?= number_format($cart['data']['priceAfterSale']) ?>₫</p>
                                </td>
                            </tr>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </table>
            </div>
            <div class="cart__summary">
                <div class="cart__summary-details">
                    <div class="cart__summary-item">
                        <span class="cart__summary-label">Tổng phụ</span>
                        <span class="cart__summary-price"><?= number_format($total_price) ?></span>
                    </div>
                    <div class="cart__summary-item">
                        <h3 class="cart__summary-total">Tổng
                            <span class="cart__summary-amount"><?= number_format($total_price) ?></span>
                        </h3>
                    </div>
                    <p class="cart__summary-note">Phí ship sẽ được tính khi thanh toán</p>
                </div>
                <!-- <textarea class="cart__summary-remarks" placeholder="Ghi chú"></textarea> -->
                <a href="/checkout" class="product__info__buy__button cart__content__fix2">Thanh toán</a>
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