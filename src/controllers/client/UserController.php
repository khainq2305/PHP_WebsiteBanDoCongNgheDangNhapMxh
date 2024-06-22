<?php

namespace src\Controllers\Client;

use src\models\Client\UserModel;

class UserController
{
    public static function edit()
    {
        $user = new UserModel();
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $userData = $user->getOneUser($id);
            if ($userData) {
                include './src/views/client/profile/my-account.php';
            } else {
                echo '<script>alert("Đã có lỗi xảy ra!"); window.location.href = "?url=?";</script>';
            }
        } else {
            echo '<script>alert("Đã cón lỗi xảy ra!"); window.location.href = "?url=?";</script>';
        }
    }

    public static function update()
    {
        $user = new UserModel();

        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $userData = $user->getOneUser($id);
        } else {
            echo "<script>alert('Invalid user ID.'); window.location.href = '?url=';</script>";
            exit;
        }

        if (isset($_POST['submit'])) {
            $userData = [
                'id' => $id,
                'username' => $_POST['username'],
                'firstName' => $_POST['firstName'],
                'lastName' => $_POST['lastName'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone']
            ];

            $result = $user->updateUser($id, $userData);

            if ($result) {
                echo "<script>alert('Cập nhật thành công!'); window.location.href = '?url=?';</script>";
                exit;
            } else {
                echo "<script>alert('Update failed');  window.location.href = '?url=?';</script>";
            }
        } else {
            echo "<script>alert('Form submission failed');  window.location.href = '?url=?';</script>";
        }
    }

    public static function changePasswordform()
    {
        include './src/views/client/profile/change-password.php';
    }
    public static function changePassword()
    {
        $user = new UserModel();

        if (isset($_POST['submit'])) {
            $id = $_SESSION['User']['id'];
            $currentPassword = $_POST['currentPassword'];
            $newPassword = $_POST['newPassword'];
            $confirmPassword = $_POST['confirmPassword'];

            $userData = $user->getOneUser($id);
            if (!$userData) {
                echo "<script>alert('Không tìm thấy người dùng'); window.location.href = '?url=?';</script>";
                exit;
            }

            if (!password_verify($currentPassword, $userData['password'])) {
                echo "<script>alert('Mật khẩu hiện tại không đúng'); window.location.href = '?url=my-account-change-password';</script>";
                exit;
            }

            if ($newPassword !== $confirmPassword) {
                echo "<script>alert('Mật khẩu mới và mật khẩu xác nhận không khớp'); window.location.href = '?url=my-account-change-password';</script>";
                exit;
            }
            $result = $user->changePassword($id, $newPassword);

            if ($result) {
                echo "<script>alert('Thay đổi mật khẩu thành công!'); window.location.href = '?url=?';</script>";
                exit;
            } else {
                echo "<script>alert('Thay đổi mật khẩu thất bại');  window.location.href = '?url=my-account-change-password';</script>";
            }
        }
    }

}