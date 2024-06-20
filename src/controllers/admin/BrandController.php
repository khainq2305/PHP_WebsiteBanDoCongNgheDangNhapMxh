<?php
namespace src\Controllers\Admin;

use src\Models\Admin\BrandModel;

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
        if ($data->num_rows > 0) {
            include './src/views/admin/pages/brands/brands.php';

        } else {

        }
    }
    public function addBrand()
    {
        if (isset($_POST['submit'])) {

            $target_dir = "public/uploads/";
            $imageFileType = strtolower(pathinfo(basename($_FILES["image"]["name"]), PATHINFO_EXTENSION));
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $nameImage = date('YmdHmi') . '.' . $imageFileType;
            $target_file = $target_dir . $nameImage;
            echo $nameImage;
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $data = [
                    'name' => $_POST['name'],
                    'image' => $nameImage,
                    'quantity' => $_POST['quantity'],
                    'status' => $_POST['status']
                ];



                $empty = array_filter($data, function ($value) {
                    return empty($value);
                });

                if (count($empty) > 0) {
                    $_SESSION['Brand']['error'] = 'Vui lòng nhập đầy đủ thông tin và hợp lệ!';
                    echo 1;
                    header('Location: /admin?url=brands-list');
                    exit;
                } else {

                    if (
                        $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "webp" && $imageFileType != "avif"
                        && $imageFileType != "gif"
                    ) {
                        $_SESSION['Brand']['error'] = "Vui lòng nhập đúng định dạng ảnh";
                        echo 2;

                        header('Location: /admin?url=brands-list');
                        exit;
                    }
                    if ($this->BrandModel->createBrand($data) === true) {
                        $_SESSION['Brand']['success'] = 'Đã thêm mới Brand thành công';
                        header('Location: /admin?url=brands-list');
                        echo 3;

                        exit;
                    } else {
                        if ($this->BrandModel->createBrand($data) === 1062) {
                            $_SESSION['Brand']['error'] = "Brand đã tồn tại";
                            header('Location: /admin?url=brands-list');
                            echo 4;

                        }
                        ;
                    }
                    ;
                }

            } else {
                header('Location: /admin?url=brands-list');

            }


        } else {
            echo 'ko co gi';
        }
    }
    public function deleteBrand()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            if ($this->BrandModel->deleteBrand($id)) {
                $_SESSION['Brand']['successDelete'] = 'Xóa thành công';
                header('Location: /admin?url=brands-list');
                echo 1;
            } else {
                $_SESSION['Brand']['failDelete'] = 'Xóa Thất bại';
                header('Location: /admin?url=brands-list');
                echo 2;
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

            $target_dir = "public/uploads/";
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
                    'quantity' => $_POST['quantity'],
                    'status' => $_POST['status']
                ];



                $empty = array_filter($data, function ($value) {
                    return empty($value);
                });

                if (count($empty) > 0) {
                    $_SESSION['Brand']['error'] = 'Vui lòng nhập đầy đủ thông tin và hợp lệ!';
                    echo 1;
                    header('Location: /admin?url=brands-list');

                    exit;
                } else {

                    if (
                        $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "webp" && $imageFileType != "avif"
                        && $imageFileType != "gif"
                    ) {
                        $_SESSION['Brand']['error'] = "Vui lòng nhập đúng định dạng ảnh";
                        echo 2;
                        header('Location: /admin?url=brands-list');

                        exit;
                    }
                    if ($this->BrandModel->editBrand($id, $data)) {
                        $_SESSION['Brand']['success'] = 'Đã sửa Brand thành công';
                        echo 3;
                        header('Location: /admin?url=brands-list');

                        exit;
                    } else {


                    }

                }

            } else {
                header('Location: /admin?url=brands-list');

                echo 5;
            }


        } else {
            echo 'ko co gi';
        }
    }
}
?>