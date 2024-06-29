<?php
if (isset($_SESSION['User'])) :
    include "./src/views/client/include/header.php";
?>
    <section class="account">
        <div class="container-fluid">
            <div class="row g-0">
                <?php include './src/views/client/profile/account-sidebar.php'; ?>
                <div class="col-lg-9">
                    <div class="account-info">
                        <div class="account-info-title">
                            <p>THÔNG TIN CÁ NHÂN</p>
                        </div>
                        <div class="account-info-form">
                            <form method="POST" action="/update-information">
                                <input type="hidden" name="method" value="POST">
                                <div class="form-group">
                                    <label for="username" class="form-label">Tên đăng nhập</label>
                                    <input type="text" id="username" name="username" class="form-control form-control-lg" value="<?php echo isset($userData['username']) ? htmlspecialchars($userData['username']) : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="firstName" class="form-label">Họ</label>
                                    <input type="text" id="firstName" name="firstName" class="form-control form-control-lg" value="<?php echo isset($userData['firstName']) ? htmlspecialchars($userData['firstName']) : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="lastName" class="form-label">Tên</label>
                                    <input type="text" id="lastName" name="lastName" class="form-control form-control-lg" value="<?php echo isset($userData['lastName']) ? htmlspecialchars($userData['lastName']) : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="phone" class="form-label">Số điện thoại</label>
                                    <input type="text" id="phone" name="phone" class="form-control form-control-lg" value="<?php echo isset($userData['phone']) ? htmlspecialchars($userData['phone']) : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="email" class="form-label">Địa chỉ Email</label>
                                    <input type="text" id="email" name="email" class="form-control form-control-lg" value="<?php echo isset($userData['email']) ? htmlspecialchars($userData['email']) : ''; ?>" <?=isset($_SESSION['access_token']) == true ? 'readonly' : ''?>>
                                </div>
                                <div class="form-group">
                                    <button type="submit" name="submit" class="btn btn-success btn-lg">
                                        Lưu thay đổi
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
    include "./src/views/client/include/footer.php";
endif
?>