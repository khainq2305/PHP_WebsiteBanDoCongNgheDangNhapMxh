<?php

namespace src\controllers\client;

use src\models\client\LoginModel;

class  LoginController {
    private $LoginModel;

    public function __construct() {
        $this->LoginModel = new LoginModel();
    }

    public function index() {
        include './src/views/client/login.php';
    }

    public function login() {
        if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $result = $this->LoginModel->login($email, $password);
            if($result) {
                header('location: ?url=home');
            } else {
                header('location: ?url=login');
            }
        } else {
            $_SESSION['user']['Error'] = 'Vui lòng nhập đầy đủ thông tin';
            header('location: ?url=login');
        }
    }

    public function logout()
    {
        unset($_SESSION['User']);
        header('Location: ?url=home');
    }
}