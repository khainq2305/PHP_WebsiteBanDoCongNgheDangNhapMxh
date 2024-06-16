<?php
include './src/views/client/include/header.php';
?>

<section class="container" style="margin: auto;">
    <div class="form-wrapper">
        <form action="" id="loginForm">

            <h1 style="text-align:center">Đăng ký</h1>
            <div>
                <div class="form-floating mb-3">
                    <input type="firstName" class="form-control shadow-none" id="floatingInput" placeholder="Họ">
                    <label for="floatingInput">Họ</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="lastName" class="form-control shadow-none" id="floatingInput" placeholder="Tên">
                    <label for=" floatingInput">Tên</label>
                </div>
                <div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control shadow-none" id="floatingInput" placeholder=Email">
                        <label for="floatingInput">Email</label>
                    </div>
                    <div class="form-floating">
                        <input type="password" class="form-control shadow-none" id="floatingPassword"
                            placeholder="Password">
                        <label for="floatingPassword">Password</label>
                    </div>
                    <button class="login-btn">Tạo tài khoản</button>
                    <div style="text-align: center; text-decoration: underline"><a href="?url=login">Đăng nhập</a></div>
                </div>
            </div>

        </form>

</section>

<?php
include './src/views/client/include/rating-footer.php';
include './src/views/client/include/footer.php';
?>