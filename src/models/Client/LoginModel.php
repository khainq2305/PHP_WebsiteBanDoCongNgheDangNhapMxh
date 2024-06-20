<?php

namespace src\models\client;

use src\models\BaseModel;
use Google\Client;

class LoginModel extends BaseModel
{

    protected $table = 'users';
    private $email = 'email';

    public function login($email, $password): bool
    {
        $sql = "SELECT * FROM $this->table WHERE $this->email=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            if (password_verify($password, $data['password'])) {
                $_SESSION['User']['Username'] = $data['username'];
                $_SESSION['User']['id'] = $data['id'];
                $_SESSION['User']['role'] = $data['role'];
                return true;
            } else {
                $_SESSION['user']['Error'] = 'Thông tin đăng nhập không chính xác';
                return false;
            }
        }
        $_SESSION['user']['Error'] = 'Thông tin đăng nhập không chính xác';
        return false;
    }
}
