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
                        <p><a href="">Đăng nhập</a></p>
                    </div>

                    <div class="form-group">
                        <input type="email" class="form-control hkt2" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Email">
                    </div>

                    <!-- <div class="payment__section__container"> 
                            <div class="payment__section__container-form" >
                                <input type="email">
                            </div>
                        </div> -->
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
                        <select>
                            <option>Việt Nam</option>
                        </select>
                        <div class="name">
                            <input type="text" placeholder="Tên" />
                            <input type="text" placeholder="Họ" />
                        </div>
                        <input type="text" placeholder="Công ty (không bắt buộc)" />
                        <input type="text" placeholder="Địa chỉ" />
                        <input type="text" placeholder="Thành phố" />
                        <input type="text" placeholder="Mã bưu chính (không bắt buộc)" />
                        <input type="text" placeholder="Điện thoại" />
                        <div class="checkbox">
                            <input type="checkbox" id="save-info" />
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
                </div>
            </div>

            <div class="payment__section__right">
                <div class="payment__section__right-ttlh">
                    <div class="payment__section__container">
                        <div class="payment__section__right-img">
                            <div class="payment__section__right-circle">1</div>
                            <img src="https://www.phongcachxanh.vn/cdn/shop/files/chu-t-khong-day-sieu-nh-pulsar-x2h-wireless-39353094996213.jpg?v=1693213465&width=800" alt="hihi">
                        </div>
                        <div class="payment__section__right-description">
                            <p>Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD 4KHz Polling Rate</p>
                            <p>black</p>
                        </div>
                        <div class="payment__section__right-pcire">
                            <p>1,200,000 đ</p>
                        </div>
                    </div>

                    <div class="payment__section__container mr10">
                        <div class="payment__section__right-img">
                            <div class="payment__section__right-circle">1</div>
                            <img src="https://www.phongcachxanh.vn/cdn/shop/files/chu-t-khong-day-sieu-nh-pulsar-x2h-wireless-39353094996213.jpg?v=1693213465&width=800" alt="hihi">
                        </div>
                        <div class="payment__section__right-description">
                            <p>Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD 4KHz Polling Rate</p>
                            <p>black</p>
                        </div>
                        <div class="payment__section__right-pcire">
                            <p>1,200,000 đ</p>
                        </div>
                    </div>

                    <div class="order-summary">
                        <h2>Order Summary</h2>
                        <div class="item">
                            <p>
                                Chuột không dây siêu nhẹ Vancer Thrash - Đi kèm dongle LCD 4KHz
                                Polling Rate
                            </p>
                            <p>3.190.000 ₫</p>
                        </div>
                        <div class="discount">
                            <input type="text" placeholder="Mã giảm giá hoặc thẻ quà tặng" />
                            <button>Áp dụng</button>
                        </div>
                        <div class="totals">
                            <p>Tổng phụ: 3.190.000 ₫</p>
                            <p>Vận chuyển: MIỄN PHÍ</p>
                            <h3>Tổng: 3.190.000 ₫</h3>
                            <p>Bao gồm 290.000 ₫ tiền thuế</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>







</body>

</html>

<?php
include './src/views/client/include/footer.php';
?>