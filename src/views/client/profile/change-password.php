<?php include "./src/views/client/include/header.php"; 

if(!isset($_SESSION['access_token'])):
?>

<section class="account">
    <div class="container-fluid">
        <div class="row g-0">
            <?php include './src/views/client/profile/account-sidebar.php'; ?>
            <div class="col-lg-9">
                <div class="change-password">
                    <div class="change-password-title">
                        <p>THAY ĐỔI MẬT KHẨU</p>
                    </div>
                    <div class="change-password-form">
                        <form method="POST" action="/change-user-password">
                            <input type="hidden" name="method" value="POST">
                            <div class="form-group">
                                <label for="currentPassword" class="form-label">Mật khẩu hiện tại</label>
                                <input type="password" id="currentPassword" name="currentPassword"
                                    class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <label for="newPassword" class="form-label">Mật khẩu mới</label>
                                <input type="password" id="newPassword" name="newPassword"
                                    class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <label for="confirmPassword" class="form-label">Xác nhận mật khẩu mới</label>
                                <input type="password" id="confirmPassword" name="confirmPassword"
                                    class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <button type="submit" name="submit" class="btn btn-success btn-lg">
                                    Đổi mật khẩu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
else :
?>
<section class="account">
    <div class="container-fluid">
        <div class="row g-0">
        <?php include './src/views/client/profile/account-sidebar.php'; ?>
        <div class="col-lg-6" style="margin-left: 1rem">
        <div class="alert alert-danger" role="alert">
            Bạn không thể đổi mật khẩu vì đã đăng nhập bằng google!
</div>
        </div>
        </div>
    </div>
</section>

<?php
endif;
include "./src/views/client/include/footer.php"; 
?>