<?php

namespace Src\Models\Client;

use src\models\BaseModel;

class UserModel extends BaseModel {
    protected $table = "users";

    private $email = 'email';
    private $password = 'password';

    public function updatePassword() {
    }


    public function login($email, $password) : bool {
        $sql = "SELECT * FROM $this->table WHERE $this->email=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            if(password_verify($password, $data['password'])) {
                $_SESSION['User']['Username'] = $data['username'];
                $_SESSION['User']['id'] = $data['id'];
                $_SESSION['User']['role'] = $data['role'];
                return true;
            } else {
                $_SESSION['User']['Error'] = 'Thông tin đăng nhập không chính xác';
                return false;
            }
        }
        return false;
    }
}

?>