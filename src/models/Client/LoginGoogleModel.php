<?php

namespace src\models\client;

use Exception;
use src\models\BaseModel;

class LoginGoogleModel extends BaseModel {
    protected $table = 'users';
    
    protected $id = 'id';

    public function checkUser($id) {
        $this->id='google_id';
        $sql = "SELECT * FROM $this->table WHERE google_id=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        var_dump($sql);
        return $stmt->get_result()->num_rows;
    }


    public function createUser($data) {
        return $this->create($data);
    }

    public function updateUser($id, array $data)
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