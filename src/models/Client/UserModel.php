<?php

namespace src\models\Client;

use src\models\BaseModel;
use mysqli;

class UserModel extends BaseModel
{
    protected $table = 'users';
    protected $id = 'id';

    public function getAllUser()
    {
        return parent::getAll();
    }
    public function getOneUser($id)
    {
        return $this->getOne($id);
    }
    public function updateUser($id, $data)
    {
        try {
            $userData = [
                'username' => $data['username'],
                'firstName' => $data['firstName'],
                'lastName' => $data['lastName'],
                'email' => $data['email'],
                'phone' => $data['phone']
            ];

            return $this->update($id, $userData);
        } catch (\Exception $e) {
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }

    public function changePassword($id, $newPassword)
    {
        try {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $sql = "UPDATE $this->table SET password = ? WHERE $this->id = ?";
            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('si', $hashedPassword, $id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                return true; 
            } else {
                return false; 
            }
        } catch (\Exception $e) {
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }

}