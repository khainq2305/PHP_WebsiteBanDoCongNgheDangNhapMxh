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
                <div class="account-info">
                    <div class="account-info-title">
                        <p>THÔNG TIN CÁ NHÂN</p>
                    </div>
                    <div class="account-info-form">
                        <form action="">
                            <div class="form-group">
                                <label for="" class="form-label">USERNAME</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">FIRST NAME</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">LAST NAME</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">PHONE</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">EMAIL</label>
                                <input type="text" class="form-control form-control-lg">
                            </div>
                            <div class="form-group">
                                <button class="btn btn-success btn-lg">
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