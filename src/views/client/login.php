<?php
if(isset($_SESSION['User'])){
    header('location: ?url=404');
}
include './src/views/client/include/header.php';
?>

<section class="container" style="margin: auto;">
    <div class="form-wrapper">

        <form action="/login-submit" id="loginForm" method="post">
            <input type="hidden" name="method" value="POST">
            <h1 style="text-align:center">Đăng nhập</h1>
            <div>
                <div class="form-floating mb-3">
                    <input type="email" class="form-control shadow-none" id="floatingInput" name="email" placeholder=Email">
                    <label for="floatingInput">Email</label>
                </div>
                <div class="form-floating">
                    <input type="password" name="password" class="form-control shadow-none" id="floatingPassword" placeholder="Password">
                    <label for="floatingPassword">Mật khẩu</label>
                </div>
                <p style="margin-top: 1rem; font-size: 14px; text-decoration: underline;"><a href="?url=forgot-password">Quên mật khẩu</a>
                </p>

                <?php
                if (isset($_SESSION['user']['Error'])) :
                ?>
                    <div class="alert alert-danger" role="alert">
                        <?=$_SESSION['user']['Error']?>
                    </div>
                <?php
                unset($_SESSION['user']['Error']);
                endif;
                ?>
                <button class="login-btn" name="submit">Đăng nhập</button>
                <div style="text-align: center; text-decoration: underline"><a href="?url=register">Đăng ký</a></div>
                <div class="media-login">
                    <p style="text-align: center;">Hoặc tiếp tục bằng</p>
                    <div class="social-icon justify-content-center">
                        <a href="/login-google"><img src="./public/assets/images/social-icon/google.png" alt=""></a>
                    </div>
                </div>

            </div>
        </form>

</section>

<?php
include './src/views/client/include/rating-footer.php';
include './src/views/client/include/footer.php';
?>