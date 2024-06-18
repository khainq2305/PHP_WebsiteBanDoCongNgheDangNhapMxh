<?php

namespace src\controllers\client;
use src\models\client\RegisterModel;

class RegisterController {

    private $RegisterModel ;
    public function __construct() {
        $this->RegisterModel = new RegisterModel();
    }

    public function index() {
        include './src/views/client/register.php';
    }
    public function register() {
        if(isset($_POST['submit'])) {
            $username = $_POST['username'];
            $firstName = $_POST['firstName'];
            $lastName = $_POST['lastName'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if(empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($username)) {
                $_SESSION['register']['error'] = 'Vui lòng nhập đầy đủ thông tin!';
                header('location: ?url=register');
            } else {
                $password = password_hash($password, PASSWORD_DEFAULT);
                $data = [
                    'firstName' => $firstName,
                    'lastName' => $lastName,
                    'email' => $email,
                    'password' => $password,
                    'username' => $username
                ];

                if($this->RegisterModel->register($data) === 1062) {
                    $_SESSION['register']['error'] = 'Tên đăng nhập hoặc email đã tồn tại';
                    header('location: ?url=register');
                } elseif($this->RegisterModel->register($data)) {
                    $_SESSION['register']['completed'] = 'Đăng ký thành công';
                    header('location: ?url=register');
                } else {
                    var_dump($this->RegisterModel->register($data));
                    $_SESSION['register']['error'] = 'Có lỗi đã xảy ra';
                    header('location: ?url=register');
                }
            }
        } else {
            header('location: ?url=404');
        }
    }
}