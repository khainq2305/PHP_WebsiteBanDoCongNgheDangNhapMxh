<?php

namespace src\Models\Client;

use Exception;
use src\models\BaseModel;

class LoginGoogleModel extends BaseModel {
    protected $table = 'users';
    
    protected $id = 'id';

    public function checkUser($id) {
        $sql = "SELECT * FROM $this->table WHERE $this->id=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);

        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->num_rows;
    }


    public function createUser($data) {
        return $this->create($data);
    }

    public function updateUser(int $id, array $data)
    {
        try {
            $sql = "UPDATE $this->table SET";
            foreach ($data as $value => $key) {
                $sql .= " $value='$key',";
            }
            $sql = rtrim($sql, ',');
            $sql .= " WHERE google_id=$id";
            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);
            return $stmt->execute();
        } catch (Exception $e) {
            $error = [
                "Error" => $e->getMessage(),
                "ErrorCode" =>  $e->getCode()
            ];
            return $error;
        }
    }
}