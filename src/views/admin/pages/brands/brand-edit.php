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
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Thêm Thương hiệu</h4>
                            <form action="?url=update-Brand" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="name">ID</label>
                                    <input type="text" class="form-control" id="id" placeholder="id" name="id"
                                        value="<?= $data['id'] ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Tên Thương hiệu</label>
                                    <input type="text" class="form-control form-control-lg" name="name"
                                        placeholder="Bàn phím.." value="<?= $data['name'] ?>" aria-label="Category Name">
                                </div>
                                <div class="form-group">
                                    <label>Hình Ảnh Thưởng Hiệu</label>
                                    <input type="file" class="form-control form-control-lg" value="<?= $data['image'] ?>" name="image"
                                        aria-label="Category Name">
                                </div>
                                <div class="form-group">
                                    <label>Số Lượng Thương hiệu</label>
                                    <input type="number" class="form-control form-control-lg" value="<?= $data['quantity'] ?>" name="quantity"
                                        placeholder="Nhập số lượng" aria-label="Category Name">
                                </div>
                                <div class="form-group">
                                    <label>Trạng thái</label>
                                    <div class="form-check form-check-success ">
                                        <select class="form-control form-control-sm col-lg-2"  name="status">
                                            <option value="1" <?= $data['status'] == 1 ? 'selected' : '' ?>>Hoạt động</option>
                                            <option value="2" <?= $data['status'] == 2 ? 'selected' : '' ?>>Không hoạt động</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary" name="submit"
                                    style="justify-self: flex-end;">Sửa</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            include './src/views/admin/layouts/footer.php';
            ?>
            <?php
            include './src/views/admin/layouts/script.php';
            ?>
        </div>
    </div>
</div>