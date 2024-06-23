<?php

namespace src\controllers\admin;

use src\models\admin\BrandModel;

class BrandController
{
    private $BrandModel;
    public function __construct()
    {
        $this->BrandModel = new BrandModel();
    }
    public function index()
    {
        $data = $this->BrandModel->getAllBrand();
        include './src/views/admin/pages/brands/brands.php';
    }
    public function addBrand()
    {
        if (isset($_POST['submit'])) {

            $target_dir = "public/uploads/brands/";
            $imageFileType = strtolower(pathinfo(basename($_FILES["image"]["name"]), PATHINFO_EXTENSION));
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $nameImage = date('YmdHmi') . basename($_FILES["image"]["name"]) . '.' . $imageFileType;
            $target_file = $target_dir . $nameImage;
            echo $nameImage;
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $data = [
                    'name' => $_POST['name'],
                    'image' => $nameImage,
                    'status' => $_POST['status']
                ];
                $empty = array_filter($data, function ($value) {
                    return empty($value);
                });
                if (count($empty) > 0) {
                    $_SESSION['Brand']['error'] = 'Vui lòng nhập đầy đủ thông tin và hợp lệ!';
                    header('Location: /admin?url=brands-list');
                    exit;
                } else {
                    if (
                        $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "webp" && $imageFileType != "avif"
                        && $imageFileType != "gif"
                    ) {
                        $_SESSION['Brand']['error'] = "Vui lòng nhập đúng định dạng ảnh";
                        header('Location: /admin?url=brands-list');
                        exit;
                    }
                    if ($this->BrandModel->createBrand($data) === true) {
                        $_SESSION['Brand']['success'] = 'Đã thêm mới Brand thành công';
                        var_dump($this->BrandModel->createBrand($data));
                        header('Location: /admin?url=brands-list');
                        exit;
                    } else {
                        if ($this->BrandModel->createBrand($data) === 1062) {
                            $_SESSION['Brand']['error'] = "Brand đã tồn tại";
                            header('Location: /admin?url=brands-list');
                        }
                    }
                }
            } else {
                header('Location: /admin?url=brands-list');
            }
        }
    }
    public function deleteBrand()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if ($this->BrandModel->deleteBrand($id) === true) {
                $_SESSION['Brand']['successDelete'] = 'Xóa thành công';
                header('Location: /admin?url=brands-list');
            } elseif ($this->BrandModel->deleteBrand($id) === 1451) {
                $_SESSION['Brand']['failDelete'] = 'Có sản phẩm đang sử dụng thương hiệu này';
                header('Location: /admin?url=brands-list');
            } else {
                $_SESSION['Brand']['failDelete'] = 'Xóa thất bại';
                header('Location: /admin?url=brands-list');

            }
        }
    }
    public function editBrand()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $data = $this->BrandModel->getOneBrand($id);
            include './src/views/admin/pages/brands/brand-edit.php';
        }
    }
    public function updateBrand()
    {
        if (isset($_POST['submit']) && !empty($_POST['id'])) {
            $id = $_POST['id'];
            $target_dir = "public/uploads/brands/";
            $imageFileType = strtolower(pathinfo(basename($_FILES["image"]["name"]), PATHINFO_EXTENSION));
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $nameImage = date('YmdHmi') . '.' . $imageFileType;
            $target_file = $target_dir . $nameImage;
            echo $nameImage;
            header('Location: /admin?url=brands-list');
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $data = [
                    'name' => $_POST['name'],
                    'image' => $nameImage,
                    'status' => $_POST['status']
                ];
                $empty = array_filter($data, function ($value) {
                    return empty($value);
                });
                if (count($empty) > 0) {
                    $_SESSION['Brand']['error'] = 'Vui lòng nhập đầy đủ thông tin và hợp lệ!';
                    header('Location: /admin?url=brands-list');
                    exit;
                } else {
                    if (
                        $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "webp" && $imageFileType != "avif"
                        && $imageFileType != "gif"
                    ) {
                        $_SESSION['Brand']['error'] = "Vui lòng nhập đúng định dạng ảnh";
                        header('Location: /admin?url=brands-list');
                        exit;
                    }
                    if ($this->BrandModel->editBrand($id, $data)) {
                        $_SESSION['Brand']['success'] = 'Đã sửa Brand thành công';
                        header('Location: /admin?url=brands-list');
                        exit;
                    }
                }
            } else {
                header('Location: /admin?url=brands-list');
            }
        }
    }
}
