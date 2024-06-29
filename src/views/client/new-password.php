<?php
    include './src/views/client/include/header.php';
?>

<section class="container" style="margin: auto auto 3rem auto;">
    <div class="form-wrapper">
        <form action="/update-password?token=<?=$_GET['token']?>" id="loginForm" method="POST">
            <input type="hidden" name="method" value="POST">
            <h1 style="text-align:center">Quên mật khẩu</h1>
            <div>
                <label class="mb-3">Điền mật khẩu mới của bạn</label>

                <div class="form-floating mb-3">
                    <input type="password"  class="form-control shadow-none" id="floatingInput" placeholder="password" name="password">
                    <label for="floatingInput">Mật khẩu mới</label>
                </div>
                <button class="login-btn" type="submit">Đổi</button>
            </div>
        </form>

</section>

<?php
    include './src/views/client/include/footer.php';
?>