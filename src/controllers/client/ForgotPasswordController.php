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
            if($result) {
                header('location: /?url=forgot-password');
            } else {
                header('location: /?url=forgot-password');   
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
                header('location: ?url=404');
            };
        } else {
            header('location: ?url=404');
        }
    }

    public function updatePassword()
    {
        if (isset($_POST['password']) && isset($_GET['token'])) {
            $token = $_GET['token'];
            $password = $_POST['password'];
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $ResetPasswordModel = new ResetPasswordModel;

            $data = [
                'password' => $hashedPassword
            ];

            if ($ResetPasswordModel->updatePassword($token, $data)) {
                header('location: ?url=changed-success');
            } else {
                header('location: ?url=404');
            };
        } else {
            header('location: ?url=404');
        }
    }
}
