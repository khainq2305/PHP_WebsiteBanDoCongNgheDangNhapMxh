<?php

namespace src\models\Admin;

use src\models\BaseModel;
use mysqli;

class User extends BaseModel
{
    protected $table = 'users';
    protected $id = 'id';

    public function getAllUser()
    {
        $sql = "SELECT users.*, 
        provinces.name AS province_name, 
        districts.name AS district_name 
        FROM $this->table 
        JOIN provinces ON provinces.id = users.province_id 
        JOIN districts ON districts.id = users.district_id";
        $result = $this->_conn->connect()->query($sql);
        return $result;
    }
    public function getOneUser($id)
    {
        $sql = "SELECT users.*, 
        provinces.name AS province_name, 
        districts.name AS district_name 
        FROM $this->table 
        JOIN provinces ON provinces.id = users.province_id 
        JOIN districts ON districts.id = users.district_id WHERE users.$this->id=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);

        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function deleteUser($id)
    {
        return parent::delete($id);
    }
    public function updateUser($id, $data)
    {
        try {
            $userData = [
                'firstName' => $data['firstName'],
                'lastName' => $data['lastName'],
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'district_id' => $data['district_id'],
                'province_id' => $data['province_id'],
                'address' => $data['address'],
                'role' => $data['role'] 
            ];

            return $this->update($id, $userData);
        } catch (\Exception $e) {
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }

    public function createUser($data)
    {
        try {
            return $this->create($data);
        } catch (\Exception $e) {
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }
}
