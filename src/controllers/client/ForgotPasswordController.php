<?php

namespace src\controllers\client;

use src\Models\ResetPasswordModel;

class ForgotPasswordController
{

    public function index()
    {
        include './src/views/client/forgot-password.php';
    }

    public function sendMail()
    {
        if (isset($_POST['email'])) {
            $email = $_POST['email'];
            $ResetPasswordModel = new ResetPasswordModel;
            $result = $ResetPasswordModel->sendEmail($email);
            if ($result) {
                $_SESSION['success'] = 'Vui lòng kiểm tra Email của bạn';

                header('location: /forgot-password');
            } elseif ($result === false) {
                $_SESSION['ForgotPassword']['no-data'] = 'Email này không tồn tại trong hệ thống';
                var_dump($result);
                header('location: /forgot-password');
            } elseif ($result == 'invalid') {
                $_SESSION['ForgotPassword']['error'] = 'Vui lòng nhập email hợp lệ';
                header('location: /forgot-password');
            }
        }
    }


    public function changePassword()
    {
        if (isset($_GET['token'])) {
            $token = $_GET['token'];
            $ResetPasswordModel = new ResetPasswordModel;
            if ($ResetPasswordModel->checkToken($token)) {
                include './src/views/client/new-password.php';
            } else {
                header('location: /404');
            };
        } else {
            header('location: /404');
        }
    }

    public function updatePassword()
    {
        if (isset($_POST['password']) && isset($_GET['token']) && !empty($_POST['password'])) {
            $token = $_GET['token'];
            $password = $_POST['password'];
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $ResetPasswordModel = new ResetPasswordModel;

            $data = [
                'password' => $hashedPassword
            ];

            if ($ResetPasswordModel->updatePassword($token, $data)) {
                header('location: /change-success');
            } else {
                header('location: /404');
            };
        } else {
            header('location: /404');
        }
    }
}
