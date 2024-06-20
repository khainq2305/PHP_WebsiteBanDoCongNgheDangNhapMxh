<div class="col-md-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Thêm Thương hiệu</h4>
            <form action="?url=add-Brand" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Tên Thương hiệu</label>
                    <input type="text" class="form-control form-control-lg" name="name" placeholder="Bàn phím.."
                        aria-label="Category Name">
                </div>
                <div class="form-group">
                    <label>Hình Ảnh Thưởng Hiệu</label>
                    <input type="file" class="form-control form-control-lg" name="image" aria-label="Category Name">
                </div>
                <div class="form-group">
                    <label>Số Lượng Thương hiệu</label>
                    <input type="number" class="form-control form-control-lg" name="quantity" placeholder="Nhập số lượng"
                        aria-label="Category Name">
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
                <button type="submit" class="btn btn-primary" name="submit" style="justify-self: flex-end;">Thêm</button>
                <?php
                if (isset($_SESSION['Brand']['error'])) :
                ?>
                    <div class="alert alert-danger mt-5" role="alert">
                        <?= $_SESSION['Brand']['error'] ?>
                    </div>
                <?php
                    unset($_SESSION['Brand']);
                endif;
                ?>
                <?php
                if (isset($_SESSION['Brand']['success'])) :
                ?>
                    <div class="alert alert-success mt-5" role="alert">
                        <?= $_SESSION['Brand']['success'] ?>
                    </div>
                <?php
                    unset($_SESSION['Brand']['success']);
                endif;
                ?>

                <?php
                if (isset($_SESSION['Brand']['failDelete'])) :
                ?>
                    <div class="alert alert-danger mt-5" role="alert">
                        <?= $_SESSION['Brand']['failDelete'] ?>
                    </div>
                <?php
                    unset($_SESSION['Brand']);
                endif;
                ?>

                <?php
                if (isset($_SESSION['Brand']['successDelete'])) :
                ?>
                    <div class="alert alert-success mt-5" role="alert">
                        <?= $_SESSION['Brand']['successDelete'] ?>
                    </div>
                <?php
                    unset($_SESSION['Brand']);
                endif;
                ?>
            </form>
        </div>
    </div>
</div>