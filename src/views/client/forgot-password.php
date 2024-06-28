<?php
include './src/views/client/include/header.php';
?>

<section class="container" style="margin: auto auto 3rem auto;">
    <div class="form-wrapper">
        <form action="/reset-password" id="loginForm" method="POST">
            <input type="hidden" name="method" value="POST">
            <h1 style="text-align:center">Quên mật khẩu</h1>
            <div>
                <label class="mb-3">Hãy nhập email của bạn</label>

                <div class="form-floating mb-3">
                    <input type="email" class="email-form form-control shadow-none" id="floatingInput" placeholder="Email" name="email" required>
                    <label for="floatingInput">Email</label>
                </div>
                <button class="login-btn" onsubmit="return validate()">Gửi</button>
                <div style="text-align: center; text-decoration: underline"><a href="?url=register">Đăng ký</a></div>
            </div>
        </form>
        <?php
        if (isset($_SESSION['success'])) :
        ?>
            <p class="text-success p-3 success-box m-auto"><?= $_SESSION['success'] ?></p>
        <?php
            unset($_SESSION['success']);
        endif;
        if (isset($_SESSION['ForgotPassword']['error'])) :
        ?>

            <p class="text-danger p-3 failed-box m-auto"><?= $_SESSION['ForgotPassword']['error'] ?></p>
        <?php
            unset($_SESSION['ForgotPassword']['error']);
        endif;
        if (isset($_SESSION['ForgotPassword']['no-data'])) :
        ?>
            <p class="text-danger p-3 failed-box m-auto"><?= $_SESSION['ForgotPassword']['no-data'] ?></p>
        <?php
            unset($_SESSION['ForgotPassword']['no-data']);
        endif;
        ?>
        


</section>
<?php
include './src/views/client/include/footer.php';
?>