<?php
if(isset($_SESSION['User'])):
include "./src/views/client/include/header.php";
?>
<section class="account">
    <div class="container-fluid">
        <div class="row g-0">
        <?php
            include './src/views/client/profile/account-sidebar.php';
            ?>
            <div class="col-lg-9">
                <div class="change-password">
                    <div class="change-password-title">
                        <p>THAY ĐỔI MẬT KHẨU</p>
                    </div>
                    <div class="change-password-form">
                        <form action="">
                            <div class="form-group">
                                <label for="" class="form-label">CURRENT PASSWORD</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">NEW PASSWORD</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">COMFIRM PASSWORD</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <button class="btn btn-success btn-lg">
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
include "./src/views/client/include/footer.php";
endif;
?>