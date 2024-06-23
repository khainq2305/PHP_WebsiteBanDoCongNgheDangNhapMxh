<?php

namespace src\models\client;

use Exception;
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

    public function getOneUserByGoogleId($googleId)
    {
        try {
            $sql = "SELECT * FROM USERS WHERE google_id = ?";
            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $googleId);
            $stmt->execute();
            $data = $stmt->get_result()->fetch_assoc();
            return $data;
        } catch (Exception $e) {
            return $e->getCode();
        }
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

    public function getUserAddress(int $id)
    {
        try {
            $sql = "SELECT provinces.name AS province_name, districts.name 
            AS district_name, wards.name AS ward_name 
            FROM users 
            JOIN provinces ON users.province_id = provinces.id 
            JOIN districts ON users.district_id = districts.id 
            JOIN wards ON users.ward_id = wards.id 
            WHERE users.id = $id";
            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        } catch (Exception $e) {
            var_dump($sql);

            return $e->getMessage();
        }
    }

    public function deleteUserAddress($id) {
        try {
            $sql = "UPDATE $this->table 
            SET province_id = NULL, 
                district_id = NULL, 
                ward_id = NULL 
            WHERE $this->id = $id;";
            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            if($stmt->affected_rows > 0):
                return true;
            endif;
            return false;
        } catch (Exception $e) {
            return $e->getMessage();
        }

    }
}
