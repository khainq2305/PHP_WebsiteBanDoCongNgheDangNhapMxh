<?php

namespace src\controllers\Admin;

use src\models\Admin\Categories;
use mysqli;

class CategoriesController
{

    public function index()
    {
        $categories = new Categories();
        $result = $categories->getAllCategories();

        if ($result !== false && $result->num_rows > 0) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            include 'src/views/admin/pages/Categories/categories.php';
        } else {
            include 'src/views/admin/pages/Categories/categories.php';
        }
    }

    public function create()
    {
        include 'src/views/admin/pages/Categories/Categories-add.php';
    }

    public function store()
    {

        if (isset($_POST['submit'])) {
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'status' => $_POST['status'],
            ];

            $categories = new Categories();
            $result = $categories->createCategories($data);
            foreach($data as $key=>$value) {
                if(empty($value)) {
                    $_SESSION['category']['error'] = 'Vui lòng nhập đầy đủ thông tin';
                    header('location: /admin/categories');
                    exit();
                }
            }
            if ($result === true) {
                echo '<script>alert("Thêm loại sản phẩm thành công"); window.location.href = "/admin/categories";</script>';
            } else {
                echo '<script>alert("Thêm loại sản phẩm thất bại"); window.location.href = "/admin/categories";</script>';
            }
        }
    }

    public function edit($id)
    {
        $categories = new Categories();
        $categoriesData = $categories->getOneCategories($id);
        if ($categoriesData) {
            include 'src/views/admin/pages/Categories/categories-edit.php';
        } else {
            echo '<script>alert("Không tìm thấy dữ liệu"); window.location.href = "?url=categories";</script>';
        }
    }
    public function update()
    {
        $id = $_POST['id'];
        $categories = new Categories();
        $categoriesData = $categories->getOneCategories($id);
        if (isset($_POST['submit'])) {
            $categoriesData = [
                'id' => $id,
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'status' => $_POST['status'],
            ];
            $result = $categories->updateCategories($id, $categoriesData);

            foreach($categoriesData as $category=>$value) {
                if(empty($value)) {
                    $_SESSION['category']['error'] = 'Vui lòng nhập đầy đủ thông tin sản phẩm';
                    header('location: /admin/categories');
                    exit();
                }
            }
            if ($result) {
                echo "<script>alert('Cập nhật thành công!'); window.location.href = '/admin/categories';</script>";
                exit;
            } else {
                echo "<script>alert('Update failed');  window.location.href = '/admin/categories';</script>";
            }
        } else {
            echo "<script>alert('Form submission failed');</script>";
        }
    }

    public function destroy($id)
    {
            $categories = new Categories();
            $result = $categories->deleteCategories($id);
            if ($result) {
                echo '<script>alert("Xóa loại sản phẩm thành công"); window.location.href = "/admin/categories";</script>';
                exit();
            } else {
                echo '<script>alert("Xóa loại sản phẩm thất bại"); window.location.href = "/admin/categories";</script>';
                exit();
            }
        }
    }
