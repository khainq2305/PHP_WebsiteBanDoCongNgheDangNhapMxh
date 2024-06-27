<?php
include './src/views/client/include/header.php';
?>
<div class="cart-container">
    <div class="cart">
        <h1 class="cart__title">Giỏ hàng</h1>
        <form action="?url=delete-all-cart" method="post">
            <button style="align-self: flex-start; border:none; background:#fff" name="delete-cart" onclick="return confirm('Bạn chắc chứ?')">Xóa toàn bộ sản phẩm</button>
        </form>
        <p class="cart__subtitle">Bạn được giao hàng miễn phí!</p>

        <div class="cart__content">
            <div class="cart__products">
                <div class="cart__header">
                    <span class="cart__header--blank" style="font-weight: bold">Hình ảnh</span>
                    <span class="cart__header--product">Sản phẩm</span>
                    <span class="cart__header--quantity">Số lượng</span>
                    <span class="cart__header--total">Tổng</span>
                </div>
                <table class="cart__table">
                    <?php
                    $total_price = 0;
                    if ($result != false) :
                        foreach ($cart_data as $cart) :
                            $unit_price = $cart['quantity'] * $cart['data']['priceAfterSale'];
                            $total_price += $unit_price;
                    ?>
                            <tr class="cart__product">
                                <td>
                                    <img class="cart__product-image" src="./public/uploads/<?= $cart['data']['image'] ?>" alt="Chuột không dây siêu nhẹ Lamzu Atlantis Mini Pro - Hỗ trợ 4KHz">
                                </td>
                                <td style="width: auto;">
                                    <div class="cart__product-details">
                                        <h2 class="cart__product-name"><?= $cart['data']['name'] ?></h2>
                                        <p class="cart__product-price"><?= $cart['data']['priceAfterSale'] ?></p>
                                        <p class="cart__product-description"><?= $cart['data']['description'] ?></p>
                                    </div>
                                </td>
                                <td>
                                    <form action="?url=update-cart" method="post" class="quantity-form">
                                        <input type="hidden" name="id" value="<?= $cart['data']['id'] ?>">
                                        <input class="cart__product-quantity" type="text" name="quantity" value="<?= $cart['quantity'] ?>" onchange="this.form.submit()">
                                        <input type="hidden" name="update-cart-item">
                                    </form>
                                    <form action="?url=delete-cart-item" method="post" class="delete-form">
                                        <input type="hidden" name="id" value="<?= $cart['data']['id'] ?>">
                                        <button name="delete-cart-item" onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này ra khỏi giỏ hàng chứ?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </button>

                                    </form>

                                </td>
                                <td class="price">
                                    <p class="cart__product-total"><?= number_format($cart['data']['priceAfterSale']) ?>₫</p>
                                </td>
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
                    <p class="cart__summary-note">Đã bao gồm thuế; Phí ship sẽ được tính khi thanh toán</p>
                </div>
                <!-- <textarea class="cart__summary-remarks" placeholder="Ghi chú"></textarea> -->
                <a class="cart__summary-button" href="?url=checkout"><i class="fa-solid fa-lock"></i>Thanh toán</a>
            </div>



        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="offset-sm-3 col-md-6">
            <h1>Thong tin thanh toan</h1>
            <form action="?url=order" method="post">

                <div class="form-group">
                    <label for="">Username</label>
                    <input type="text" name="username" id="" class="form-control" placeholder="" value="<?= $user_data['username'] ?>" disabled>
                </div>
                <div class="form-group">
                    <label for="">Name</label>
                    <input type="text" name="name" id="" class="form-control" placeholder="" value="<?= $user_data['firstName'].' '.$user_data['lastName'] ?>">
                </div>
                <div class="form-group">
                    <label for="">Phone</label>
                    <input type="text" name="phone" id="" class="form-control" placeholder="" value="<?= $user_data['phone'] ?>">
                </div>
                <div class="form-group">
                    <label for="">Email</label>
                    <input type="text" name="email" id="" class="form-control" placeholder="" value="<?= $user_data['email'] ?>">
                </div>
                <div class="form-group">
                    <label for="">Address</label>
                    <input type="text" name="address" id="" class="form-control" placeholder="" value="<?= $user_data['address'] ?>">
                </div>
                <div class="form-group">
                    <label for="">Total price</label>
                    <input type="text" name="price" id="" class="form-control" placeholder="" value="<?= $total_price ?>">
                </div>
                <button class="btn btn-outline-info" type="submit">Dat hang</button>

            </form>
        </div>
    </div>


</div>

<?php
include './src/views/client/include/rating-footer.php';
?>
<?php
include './src/views/client/include/footer.php';
?>