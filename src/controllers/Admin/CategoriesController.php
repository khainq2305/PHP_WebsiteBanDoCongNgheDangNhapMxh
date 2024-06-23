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
            if ($result === true) {
                echo '<script>alert("Thêm loại sản phẩm thành công"); window.location.href = "?url=categories";</script>';
                // exit();
            } else {
                echo '<script>alert("Thêm loại sản phẩm thất bại"); window.location.href = "?url=categories-add";</script>';
            }
        }
    }

    public function edit()
    {
        $categories = new Categories();
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $categoriesData = $categories->getOneCategories($id);
            if ($categoriesData) {
                include 'src/views/admin/pages/Categories/categories-edit.php';
            } else {
                echo '<script>alert("Không tìm thấy dữ liệu"); window.location.href = "?url=categories";</script>';
            }
        } else {
            echo '<script>alert("Không nhận được ID "); window.location.href = "?url=edit-categories";</script>';
        }
    }
    public function update()
    {
        $categories = new Categories();

        if (isset($_POST['id'])) {
            $id = (int) $_POST['id'];
            $categoriesData = $categories->getOneCategories($id);
        } else {
            echo "<script>alert('Invalid categories ID.'); window.location.href = '?url=categories';</script>";
            // exit;
        }

        if (isset($_POST['submit'])) {
            $categoriesData = [
                'id' => $id,
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'status' => $_POST['status'],
            ];
            $result = $categories->updateCategories($id, $categoriesData);

            if ($result) {
                echo "<script>alert('Cập nhật thành công!'); window.location.href = '?url=categories';</script>";
                exit;
            } else {
                echo "<script>alert('Update failed');  window.location.href = '?url=edit-categories';</script>";
            }
        } else {
            echo "<script>alert('Form submission failed');</script>";
        }
    }

    public function destroy()
    {
        if (isset($_GET['url']) && $_GET['url'] == 'delete-categories' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $categories = new Categories();
            $result = $categories->deleteCategories($id);
            if ($result) {
                echo '<script>alert("Xóa loại sản phẩm thành công"); window.location.href = "?url=categories";</script>';
                exit();
            } else {
                echo '<script>alert("Xóa loại sản phẩm thất bại"); window.location.href = "?url=categories";</script>';
                exit();
            }
        }
    }
}
