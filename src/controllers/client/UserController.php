<?php

namespace src\Controllers\Client;

use src\Models\Client\UserModel;

class UserController {

    private $UserModel;

    public function __construct()
    {
        $this->UserModel = new UserModel;
    }
    public function index() {
        include './src/views/client/login.php';
    }


    public function login() {
        if(isset($_POST['submit']) && !empty($_POST['email']) && !empty($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $result = $this->UserModel->login($email, $password);
            if($result) {
                header('location: ?url=home');
            } else {
                header('location: ?url=login');
            }
        } else {
            header('location: ?url=404');
        }
    }
}






?>