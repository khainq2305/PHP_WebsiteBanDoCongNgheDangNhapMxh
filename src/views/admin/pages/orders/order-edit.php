<?php include './src/views/admin/layouts/header.php'; ?>

<div class="container-scroller">
    <?php include './src/views/admin/layouts/navbar.php'; ?>
    <div class="container-fluid page-body-wrapper">
        <?php include './src/views/admin/layouts/sidebar.php'; ?>
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="row mt-4">
                    <div class="col-12 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Sửa Đơn Hàng</h4>
                                <form class="form-sample" action="/admin/update-order"
                                    method="POST">
                                    <input type="hidden" name="id" value="<?=$orderData['id']?>">
                                    <input type="hidden" name="method" value="POST">
                                    <p class="card-description">Thông tin đơn hàng</p>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Email</label>
                                                <div class="col-sm-9">
                                                    <input type="text"
                                                        class="form-control <?php if (!empty($emailError))
                                                            echo 'is-invalid'; ?>"
                                                        name="email"
                                                        value="<?php echo htmlspecialchars($orderData['email']); ?>" />
                                                    <?php if (!empty($emailError)): ?>
                                                        <div class="invalid-feedback"><?php echo $emailError; ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Số điện thoại</label>
                                                <div class="col-sm-9">
                                                    <input type="text"
                                                        class="form-control <?php if (!empty($phoneError))
                                                            echo 'is-invalid'; ?>"
                                                        name="phone"
                                                        value="<?php echo htmlspecialchars($orderData['phone']); ?>" />
                                                    <?php if (!empty($phoneError)): ?>
                                                        <div class="invalid-feedback"><?php echo $phoneError; ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Địa chỉ</label>
                                                <div class="col-sm-9">
                                                    <input type="text"
                                                        class="form-control <?php if (!empty($addressError))
                                                            echo 'is-invalid'; ?>"
                                                        name="address"
                                                        value="<?php echo htmlspecialchars($orderData['address']); ?>" />
                                                    <?php if (!empty($addressError)): ?>
                                                        <div class="invalid-feedback"><?php echo $addressError; ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label">Trạng thái</label>
                                                <div class="col-sm-9">
                                                    <select
                                                        class="form-control <?php if (!empty($statusError))
                                                            echo 'is-invalid'; ?>"
                                                        name="status" id="status">
                                                        <option value="1" <?php if ($orderData['status'] == 1)
                                                            echo 'selected'; ?>>Đang chờ thanh toán</option>
                                                        <option value="2" <?php if ($orderData['status'] == 2)
                                                            echo 'selected'; ?>>Đã thanh toán</option>
                                                        <option value="3" <?php if ($orderData['status'] == 3)
                                                            echo 'selected'; ?>>Thành công</option>
                                                        <option value="4" <?php if ($orderData['status'] == 4)
                                                            echo 'selected'; ?>>Đã hủy</option>
                                                    </select>
                                                    <?php if (!empty($statusError)): ?>
                                                        <div class="invalid-feedback"><?php echo $statusError; ?></div>
                                                    <?php endif; ?>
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
            <?php include './src/views/admin/layouts/footer.php'; ?>
        </div>
    </div>
</div>
<?php include './src/views/admin/layouts/script.php'; ?>