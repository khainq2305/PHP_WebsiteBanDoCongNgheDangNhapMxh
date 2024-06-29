<?php
include './src/views/client/include/header.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./../../../../public/styles/main.css">
    <link rel="icon" type="image/x-icon" href="./../../../../public/assets/images/logoImg/logo_2new.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Bee technova</title>
</head>

<body>
    <header id="payment">
        <div class="payment__header">
            <div class="payment__header__left">
                <img src="./../../../../public/assets/images/logoImg/logo_2new.png" alt="">
            </div>
            <div class="payment__header__right">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>
        <hr>
    </header>
    <section>
        <div class="payment__section">
            <div class="payment__section__left">
                <div class="payment__section__left-text">
                    <div class="payment__section__left-ttlh">
                        <h3>Thông tin liên hệ</h3>
                    </div>
                    <form action="/order" method="post" id="paymentForm">
                        <input type="hidden" name="method" value="POST">
                        <div class="form-group">
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name='email' value='<?= $user_data['email'] ?>' placeholder="Email">
                        </div>


                        <div class="payment__section__container">
                            <input class="payment__section__checkbox" type="checkbox">
                            <label for="">Gửi cho tôi tin tức và ưu đãi qua email</label>
                        </div>

                        <h3 class="payment__section__left-ttlh ">Giao hàng</h3>

                        <div class="option">
                            <input type="radio" id="van_chuyen" name="shipping" value="van_chuyen" checked />
                            <label for="van_chuyen">
                                <span class="text">Vận chuyển</span>
                                <span class="icon">&#128663;</span>
                            </label>
                        </div>

                        <div class="option">
                            <input type="radio" id="nhan_tai_cua_hang" name="shipping" value="nhan_tai_cua_hang" />
                            <label for="nhan_tai_cua_hang">
                                <span class="text">Nhận hàng tại cửa hàng</span>
                                <span class="icon">&#127970;</span>
                            </label>
                        </div>

                        <div class="shipping-details">
                            <div class="name">
                                <input class="cnvc" type="text" placeholder="Tên" name="name" value="<?= $user_data['firstName'] . ' ' . $user_data['lastName'] ?>" />
                            </div>
                            <?php
                            if (isset($province_data)) :
                            ?>
                                <input class="cnvc" type="text" placeholder="Địa chỉ" name="address" value="<?= $province_data['province_name'] . ', ' . $province_data['district_name'] . ', ' . $province_data['ward_name'] . ', ' . $user_data['address'] ?>" />
                            <?php
                            else :
                            ?>
                                <input class="cnvc" type="text" placeholder="Địa chỉ" name="address" />
                            <?php
                            endif
                            ?>
                            <input class="cnvc" type="text" placeholder="Điện thoại" name="phone" value="<?= $user_data['phone'] ?>" />
                            <div class="checkbox">
                                <input  type="checkbox" id="save-info" />
                                <label for="save-info">Lưu lại thông tin</label>
                            </div>
                        </div>

                        <div class="shipping-methods">
                            <h3>Phương thức vận chuyển</h3>
                            <div class="method">
                                <input type="radio" id="grab" name="delivery-method" />
                                <label for="grab">Khách tự book Grab (TP.HCM)</label>
                            </div>
                            <div class="method">
                                <input type="radio" id="free-hcm" name="delivery-method" checked />
                                <label for="free-hcm">Miễn phí HCM (trong ngày)</label>
                            </div>
                            <div class="method">
                                <input type="radio" id="free-national" name="delivery-method" />
                                <label for="free-national">Miễn phí toàn quốc (2 ~ 7 ngày)</label>
                            </div>
                        </div>
                        <button type="submit" class="button_thanhtoan">THANH TOÁN NGAY</button>

                    </form>
                </div>
            </div>

            <div class="payment__section__right">
                <div class="payment__section__right-ttlh">
                    <?php
                    $total_price = 0;
                    foreach ($cart_data as $cart) :
                        $unit_price = $cart['quantity'] * $cart['data']['priceAfterSale'];
                        $total_price += $unit_price;
                    ?>
                        <div class="payment__section__container">

                            <div class="payment__section__right-img" style="position: relative;">
                                <div class="payment__section__right-circle">1</div>
                                <img src="./public/uploads/<?= $cart['data']['image'] ?>" style="object-fit:cover; width:100%; height:100%">
                            </div>
                            <div class="payment__section__right-description dlnonene ">
                                <p class="clamp-text" ><?= $cart['data']['name'] ?></p>
                                <p><?= $cart['quantity'] ?></p>
                            </div>
                            <div class="payment__section__right-pcire">
                                <p><?= number_format($cart['data']['priceAfterSale']) ?></p>
                            </div>
                        </div>
                    <?php
                    endforeach;
                    ?>

                    <input type="hidden" name="price" value="<?= $total_price ?>" form="paymentForm">


                    <div class="order-summary">
                        <div class="discount">
                            <input class="cnvc" type="text" placeholder="Mã giảm giá hoặc thẻ quà tặng" />
                            <button>Áp dụng</button>
                        </div>
                        <div class="totals">
                            <p>Vận chuyển: MIỄN PHÍ</p>
                            <h3>Tổng: <?= number_format($total_price) ?> ₫</h3>
                            <p>Phương thức thanh toán: Tiền mặt</p>
                        </div>
                    </div>
                    <?php
                    if (isset($_SESSION['checkout']['error'])) :
                    ?>
                        <div class="alert alert-danger" role="alert">
                            <?= $_SESSION['checkout']['error'] ?>
                        </div>
                    <?php
                    unset($_SESSION['checkout']['error']);
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </section>






    <script src="./public/assets/js/provinceAPI.js"></script>
</body>

</html>

<?php
include './src/views/client/include/footer.php';
?>