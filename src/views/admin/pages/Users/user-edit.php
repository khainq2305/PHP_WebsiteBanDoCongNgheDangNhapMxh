<?php
include './src/views/admin/layouts/header.php';
?>

<div class="container-scroller">
    <?php
    include './src/views/admin/layouts/navbar.php';
    ?>
    <div class="container-fluid page-body-wrapper">
        <?php
        include './src/views/admin/layouts/sidebar.php';
        ?>
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="row mt-4">
                    <div class="col-12 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Chỉnh sửa người dùng</h4>
                                <form class="form-sample" action="?url=users-update&id=<?php echo $userData['id']; ?>"
                                    method="post">
                                    <p class="card-description">
                                        Thông tin cá nhân
                                    </p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Họ</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control" name="lastName"
                                                        value="<?php echo $userData['lastName']; ?>" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Tên</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control" name="firstName"
                                                        value="<?php echo $userData['firstName']; ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Email</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control" name="email"
                                                        value="<?php echo $userData['email']; ?>" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Số điện thoại</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control" name="phone"
                                                        value="<?php echo $userData['phone']; ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Username</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control" name="username"
                                                        value="<?php echo $userData['username']; ?>" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Password</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control" name="password"
                                                        value="<?php echo $userData['password']; ?>" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="card-description">
                                        Địa chỉ
                                    </p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Tỉnh/Thành</label>
                                                <div class="col-sm-9">
                                                    <select class="form-control" name="province_id" id="city">
                                                        <option value=""><?php echo $userData['province_name']; ?>
                                                        </option>
                                                        <option value="2">2</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Quận/Huyện</label>
                                                <div class="col-sm-9">
                                                    <select class="form-control" name="district_id" id="district">
                                                        <option value=""><?php echo $userData['district_name']; ?>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Địa chỉ chi tiết</label>
                                                <div class="col-sm-12">
                                                    <input type="text" class="form-control" name="address"
                                                        value="<?php echo $userData['address']; ?>" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Role</label>
                                                <div class="col-sm-12">
                                                    <select class="form-control" name="role" id="role">
                                                        <option value="1" <?php echo ($userData['role'] == 1) ? 'selected' : ''; ?>>client</option>
                                                        <option value="2" <?php echo ($userData['role'] == 2) ? 'selected' : ''; ?>>admin</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-end">
                                        <button type="submit" class="btn btn-primary" name="submit">Cập nhật</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            include './src/views/admin/layouts/footer.php';
            ?>
        </div>
    </div>
</div>
<?php
include './src/views/admin/layouts/script.php';
?>
<script src="./public/assets/js/provinceAPI.js"></script>

</body>

</html>