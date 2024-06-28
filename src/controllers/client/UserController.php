<?php

namespace src\controllers\client;

use src\controllers\ProvinceController;
use src\models\client\UserModel;

class UserController
{
    public static function edit()
    {
        $user = new UserModel();
        if (isset($_SESSION['User']['id'])) {
            $id = $_SESSION['User']['id'];
            $userData = $user->getOneUser($id);
            if ($userData) {
                include './src/views/client/profile/my-account.php';
            } else {
                // echo '<script>alert("Đã có lỗi xảy ra!"); window.location.href = "=?";</script>';
                var_dump($userData);
            }
        } else {
            echo '<script>alert("Đã cón lỗi xảy ra!"); window.location.href = "/my-account";</script>';
        }
    }

    public static function update()
    {
        $user = new UserModel();

        if (isset($_SESSION['User']['id'])) {
            $id = $_SESSION['User']['id'];
            $userData = $user->getOneUser($id);
        } else {
            echo "<script>alert('Invalid user ID.'); window.location.href = '/home';</script>";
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
                echo "<script>alert('Cập nhật thành công!'); window.location.href = '/my-account';</script>";
                $_SESSION['User']['username'] =$_POST['username'];
                $_SESSION['User']['firstName'] = $_POST['firstName'];
                $_SESSION['User']['lastName'] = $_POST['lastName'];
                $_SESSION['User']['email'] = $_POST['email'];
                $_SESSION['User']['phone'] = $_POST['phone'];
                exit;
            } else {
                echo "<script>alert('Update failed');  window.location.href = '/my-account';</script>";
            }
        } else {
            echo "<script>alert('Form submission failed');  window.location.href = '/my-account';</script>";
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
                echo "<script>alert('Không tìm thấy người dùng'); window.location.href = '/home';</script>";
                exit;
            }

            if (!password_verify($currentPassword, $userData['password'])) {
                echo "<script>alert('Mật khẩu hiện tại không đúng'); window.location.href = '/my-account/change-password';</script>";
                exit;
            }

            if ($newPassword !== $confirmPassword) {
                echo "<script>alert('Mật khẩu mới và mật khẩu xác nhận không khớp'); window.location.href = '/my-account/change-password';</script>";
                exit;
            }
            $result = $user->changePassword($id, $newPassword);

            if ($result) {
                echo "<script>alert('Thay đổi mật khẩu thành công!'); window.location.href = '/my-account/change-password';</script>";
                exit;
            } else {
                echo "<script>alert('Thay đổi mật khẩu thất bại');  window.location.href = '/my-account/change-password';</script>";
            }
        }
    }


    public function changeAddress()
    {
        if (isset($_POST['submit'])) {
            $data = [
                'province_id' =>  $_POST['city'],
                'district_id' => $_POST['district'],
                'ward_id' => $_POST['ward'],
                'address' => $_POST['address']
            ];

            $invalid = [];
            foreach ($data as $address) {
                if (empty($address)) {
                    $invalid[]  = [$address];
                }
            }

            if (count($invalid) > 0) {
                $_SESSION['address']['error'] = "Vui lòng nhập đầy đủ thông tin địa chỉ";
                header('location: /my-account/change-address');
                exit();
            } else {
                $UserModel = new UserModel();
                if ($UserModel->update($_SESSION['User']['id'], $data) === true) {
                    $_SESSION['address']['completed'] = 'Thêm địa chỉ thành công';
                    header('location: /my-account/change-address');

                    exit;
                } else {
                    $_SESSION['address']['fail'] = 'Thêm địa chỉ thất bại';
                    header('location: /my-account/change-address');
                    exit;
                }
            }
        } else {
            header('location: /404');
            exit;
        }
    }



    public function showChangeAddressPage()
    {
        $UserModel = new UserModel();
        $dataUser = $UserModel->getOneUser($_SESSION['User']['id']);
        $address = $UserModel->getUserAddress($_SESSION['User']['id']);
        include './src/views/client/profile/address.php';
    }

    public function deleteUserAddress()
    {
        if (isset($_SESSION['User'])) {
            $id = $_SESSION['User']['id'];
            $UserModel = new UserModel();
        }
        $result = $UserModel->deleteUserAddress($id);
        if ($result === true) {
            header('location: /my-account/change-address');
        } else {
            $_SESSION['address']['error'] = 'Có lỗi đã xảy ra, mã lỗi: ' . $result;
            header('location: /my-account/change-address');
        }
    }

    public function showChangePassword() {
        if(isset($_SESSION['User']['id'])) {
            include './src/views/client/profile/change-password.php';
        } else {
            header('location: /404');
        }
    }
}
