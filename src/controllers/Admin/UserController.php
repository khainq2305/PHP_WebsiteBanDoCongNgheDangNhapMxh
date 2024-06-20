<?php

namespace src\controllers\Admin;

use src\models\Admin\User;
use mysqli;

class UserController
{

    public static function index()
    {
        $user = new User();
        $result = $user->getAllUser();

        if ($result !== false && $result->num_rows > 0) {
            $result = $result->fetch_all(MYSQLI_ASSOC);
            include 'src/views/admin/pages/Users/users.php';
        } else {
            include 'src/views/admin/pages/Users/users.php';
        }
    }

    public static function create()
    {
        include 'src/views/admin/pages/Users/users.php';
    }

    public static function store()
    {
        $user = new User();

        if (isset($_POST['submit'])) {
            $data = [
                'firstName' => $_POST['firstName'],
                'lastName' => $_POST['lastName'],
                'username' => $_POST['username'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'password' => $_POST['password'],
                'district_id' => $_POST['district_id'],
                'province_id' => $_POST['province_id'],
                'address' => $_POST['address']
            ];

            $result = $user->createUser($data);



            if ($result === true) {
                echo '<script>alert("Thêm người dùng thành công"); window.location.href = "?url=users";</script>';
                exit();
            } else {
                // echo '<script>alert("Thêm người dùng thất bại"); window.location.href = "?url=users-create";</script>';
                var_dump($data);
                var_dump($user->createUser($data));
            }
        }
    }

    public static function edit()
    {
        $user = new User();
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $userData = $user->getOneUser($id);
            if ($userData) {
                include 'src/views/admin/pages/Users/user-edit.php';
            } else {
                echo '<script>alert("Không tìm thấy dữ liệu"); window.location.href = "?url=users";</script>';
            }
        } else {
            echo '<script>alert("Không nhận được ID "); window.location.href = "?url=users-edit";</script>';
        }
    }
    public static function update()
    {
        $user = new User();

        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $userData = $user->getOneUser($id);
        } else {
            echo "<script>alert('Invalid user ID.'); window.location.href = '?url=users';</script>";
            exit;
        }

        if (isset($_POST['submit'])) {
            $userData = [
                'id' => $id,
                'firstName' => $_POST['firstName'],
                'lastName' => $_POST['lastName'],
                'username' => $_POST['username'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'password' => $_POST['password'],
                'district_id' => $_POST['district_id'] ?: null,
                'province_id' => $_POST['province_id'] ?: null,
                'address' => $_POST['address']
            ];

            $result = $user->updateUser($id, $userData);

            if ($result) {
                echo "<script>alert('Cập nhật thành công!'); window.location.href = '?url=users';</script>";
                exit;
            } else {
                echo "<script>alert('Update failed');  window.location.href = '?url=users-edit';</script>";
            }
        } else {
            echo "<script>alert('Form submission failed');</script>";
        }
    }

    public static function destroy()
    {
        if (isset($_GET['url']) && $_GET['url'] == 'users-delete' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $user = new User();
            $result = $user->deleteUser($id);

            if ($result) {
                // Xóa thành công
                echo '<script>alert("Xóa người dùng thành công"); window.location.href = "?url=users";</script>';
                exit();
            } else {
                // Xóa thất bại
                echo '<script>alert("Xóa người dùng thất bại"); window.location.href = "?url=users";</script>';
                exit();
            }
        }
    }

}