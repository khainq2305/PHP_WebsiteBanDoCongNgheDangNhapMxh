<?php
include './src/views/client/include/header.php';
?>

<section class="container" style="margin: auto;">
    <div class="form-wrapper">
        <form action="/register-submit" method="post" id="loginForm">
            <input type="hidden" name="method" value="POST">
            <h1 style="text-align:center">Đăng ký</h1>
            <div>
                <div class="form-floating mb-3">
                    <input type="firstName" class="form-control shadow-none" id="floatingInput" placeholder="Họ" name="firstName">
                    <label for="floatingInput">Họ</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="lastName" class="form-control shadow-none" id="floatingInput" placeholder="Tên" name = "lastName">
                    <label for=" floatingInput">Tên</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="lastName" class="form-control shadow-none" id="floatingInput" placeholder="Tên" name = "username">
                    <label for=" floatingInput">Tên đăng nhập</label>
                </div>
                <div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control shadow-none" id="floatingInput" placeholder=Email" name="email">
                        <label for="floatingInput">Email</label>
                    </div>
                    <div class="form-floating">
                        <input type="password" class="form-control shadow-none" id="floatingPassword" placeholder="Password" name="password">
                        <label for="floatingPassword">Password</label>
                    </div>
                    <button class="login-btn" name="submit">Tạo tài khoản</button>
                    <div style="text-align: center; text-decoration: underline"><a href="?url=login">Đăng nhập</a></div>
                    <?php
                    if (isset($_SESSION['register']['error'])) :
                    ?>
                        <div class="alert alert-danger" role="alert">
                            <?=$_SESSION['register']['error']?>
                        </div>
                    <?php
                    unset($_SESSION['register']['error']);
                    endif;
                    ?>
                                        <?php
                    if (isset($_SESSION['register']['completed'])) :
                    ?>
                        <div class="alert alert-success" role="alert">
                            <?=$_SESSION['register']['completed']?>
                        </div>
                    <?php
                    unset($_SESSION['register']['completed']);
                    endif;
                    ?>
                </div>
            </div>

        </form>

</section>

<?php
include './src/views/client/include/rating-footer.php';
include './src/views/client/include/footer.php';
?>