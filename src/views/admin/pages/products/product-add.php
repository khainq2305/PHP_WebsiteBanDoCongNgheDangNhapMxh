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
<?php
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>

<div class="col-12 grid-margin ">
    <div class="card">
        <div class="card-body">
            <div class="container">
                <?php
                if (isset($_SESSION['success'])):
                    ?>
                    <div class="alert alert-success btn-close">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <strong>Success!</strong> <?= $_SESSION['success'] ?>
                    </div>
                    <?php
                endif;
                ?>
                <?php
                if (isset($_SESSION['error'])):
                    ?>

                    <div class="alert alert-danger btn-close">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <strong>Success!</strong> <?= $_SESSION['error'] ?>
                    </div>
                    <?php
                endif;
                ?>
            </div>
            <h4 class="card-title">Thêm sản phẩm</h4>
            <form class="forms-sample" action="/admin/add-product" method="post" enctype="multipart/form-data">
                <input type="hidden" name="method" value="POST">
                <div class="form-group">
                    <label for="name">Tên sản phẩm</label>
                    <input type="text" class="form-control" name="name" id="name" value="<?= $_POST['name'] ?? ''; ?>"
                        placeholder="Name" oninput="removeError('name-error')">
                    <span class="text-danger" id="name-error"><?= $errors['name'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="description">Mô tả sản phẩm</label>
                    <textarea class="form-control" id="description" rows="4" name="description"
                        oninput="removeError('description-error')"><?= $_POST['description'] ?? ''; ?></textarea>
                    <span class="text-danger" id="description-error"><?= $errors['description'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="brand_id">Thương hiệu</label>
                    <select class="form-control" id="brand_id" name="brand_id" oninput="removeError('brand_id-error')">
                        <option value="">Chọn thương hiệu</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= $brand['id']; ?>" <?= (isset($_POST['brand_id']) && $_POST['brand_id'] == $brand['id']) ? 'selected' : ''; ?>><?= $brand['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger" id="brand_id-error"><?= $errors['brand_id'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="category_id">Phân loại sản phẩm</label>
                    <select class="form-control" id="category_id" name="category_id"
                        oninput="removeError('category_id-error')">
                        <option value="">Chọn loại sản phẩm</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id']; ?>" <?= (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>><?= $category['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-danger" id="category_id-error"><?= $errors['category_id'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="price">Giá tiền</label>
                    <input type="number" class="form-control" name="price" id="price"
                        value="<?= $_POST['price'] ?? ''; ?>" placeholder="Price" oninput="removeError('price-error')">
                    <span class="text-danger" id="price-error"><?= $errors['price'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="quantity">Số lượng</label>
                    <input type="number" class="form-control" name="quantity" id="quantity"
                        value="<?= $_POST['quantity'] ?? ''; ?>" placeholder="Quantity"
                        oninput="removeError('quantity-error')">
                    <span class="text-danger" id="quantity-error"><?= $errors['quantity'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="discountRate">Giá giảm (%)</label>
                    <input type="number" class="form-control" name="discountRate" id="discountRate"
                        value="<?= $_POST['discountRate'] ?? ''; ?>" placeholder="Discount Rate"
                        oninput="removeError('discountRate-error')">
                    <span class="text-danger" id="discountRate-error"><?= $errors['discountRate'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="weight">Trọng lượng (kg)</label>
                    <input type="number" class="form-control" name="weight" id="weight"
                        value="<?= $_POST['weight'] ?? ''; ?>" placeholder="Weight"
                        oninput="removeError('weight-error')">
                    <span class="text-danger" id="weight-error"><?= $errors['weight'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="height">Chiều cao (cm)</label>
                    <input type="number" class="form-control" name="height" id="height"
                        value="<?= $_POST['height'] ?? ''; ?>" placeholder="Height"
                        oninput="removeError('height-error')">
                    <span class="text-danger" id="height-error"><?= $errors['height'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="width">Chiều rộng (cm)</label>
                    <input type="number" class="form-control" name="width" id="width"
                        value="<?= $_POST['width'] ?? ''; ?>" placeholder="Width" oninput="removeError('width-error')">
                    <span class="text-danger" id="width-error"><?= $errors['width'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="image">Hình ảnh</label>
                    <input type="file" name="image" class="form-control file-upload-info" placeholder="Upload Image"
                        onchange="removeError('image-error')">

                    <span class="text-danger" id="image-error"><?= $errors['image'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="thumbnail">Thumbnail</label>
                    <input type="file" name="thumbnail[]" multiple class="form-control file-upload-info" placeholder="Upload Thumbnail" onchange="removeError('thumbnail-error')">

                    <span class="text-danger" id="thumbnail-error"><?= $errors['thumbnail'] ?? ''; ?></span>
                </div>

                <div class="form-group">
                    <label>Trạng thái</label>
                    <div class="form-check form-check-success ">
                        <select class="form-control form-control-sm col-lg-2" name="status">
                            <option value="1">Hoạt động</option>
                            <option value="2">Không hoạt động</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mr-2" name="submit">Cập nhật</button>
                <a href="/admin?url=products" class="btn btn-light">Hủy bỏ</a>
            </form>
        </div>
    </div>

</div>
<script>
    document.querySelector('button.file-upload-browse').addEventListener('click', function () {
        this.previousElementSibling.click();
    });

    function removeError(errorId) {
        document.getElementById(errorId).innerText = '';
    }
</script>
<?php
unset($_SESSION['success']);
unset($_SESSION['error']);
?>