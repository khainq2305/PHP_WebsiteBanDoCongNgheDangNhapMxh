<?php

namespace src\models;

use Exception;
use src\interfaces\CrudInterface;
use mysqli;

abstract class BaseModel implements CrudInterface
{
    protected $_conn;

    protected $table;
    protected $id;
    public function __construct()
    {
        $this->_conn = new Database();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM $this->table";
        $result = $this->_conn->connect()->query($sql);
        return $result;
    }
    public function getOne(int $id)
    {
        // $sql = "SELECT * FROM $this->table WHERE $this->id=$id";
        // $result = $this->_conn->connect()->query($sql);
        // return $result->fetch_assoc();

        $sql = "SELECT * FROM $this->table WHERE $this->id=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);

        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function create(array $data)
    {
        // $sql ="INSERT INTO $this->table (name, description, status) VALUES ('category test', 'category test description', '1')";

        // $result = $this->_conn->connect()->query($sql);
        // return $result;

        try {
            $sql = "INSERT INTO $this->table (";
            foreach ($data as $key => $value) {
                $sql .= "$key, ";
            }
            // INSERT INTO $this->table (name, description, status, 
            $sql = rtrim($sql, ", ");
            // INSERT INTO $this->table (name, description, status
            $sql .=   " ) VALUES (";
            // INSERT INTO $this->table (name, description, status) VALUES (
            foreach ($data as $key => $value) {
                $sql .= "'$value', ";
            }

            // INSERT INTO $this->table (name, description, status) VALUES ('category test', 'category test description', '1', 
            $sql = rtrim($sql, ", ");
            // INSERT INTO $this->table (name, description, status) VALUES ('category test', 'category test description', '1'

            $sql .= ")";
            // INSERT INTO $this->table (name, description, status) VALUES ('category test', 'category test description', '1')

            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);

            return $stmt->execute();
        } catch (Exception $e) {
            return $e->getCode();
        }
    }
    public function update(int $id, array $data)
    {
        try {
            $sql = "UPDATE $this->table SET";
            foreach ($data as $value => $key) {
                $sql .= " $value='$key',";
            }
            $sql = rtrim($sql, ',');
            $sql .= " WHERE $this->id=$id";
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
    public function delete(int $id)
    {
        try {
            $sql = "DELETE FROM $this->table WHERE $this->id=?";
            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);
    
            $stmt->bind_param('i', $id);
            return $stmt->execute();
        } catch (Exception $e) {
            return $e->getCode();
        }

    }

    public function login($username, $password)
    {
        $sql = "SELECT * FROM $this->table WHERE username=? AND password=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);

        $stmt->bind_param('ss', $username, $password);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function getAllByStatus()
    {
        $sql = "SELECT * FROM $this->table WHERE status=1";
        $result = $this->_conn->connect()->query($sql);
        return $result;
    }
    public function createReturnId(array $data)
    {
        // $sql ="INSERT INTO $this->table (name, description, status) VALUES ('category test', 'category test description', '1')";

        // $result = $this->_conn->connect()->query($sql);
        // return $result;

        try {
            $sql = "INSERT INTO $this->table (";
            foreach ($data as $key => $value) {
                $sql .= "$key, ";
            }
            // INSERT INTO $this->table (name, description, status, 
            $sql = rtrim($sql, ", ");
            // INSERT INTO $this->table (name, description, status
            $sql .=   " ) VALUES (";
            // INSERT INTO $this->table (name, description, status) VALUES (
            foreach ($data as $key => $value) {
                $sql .= "'$value', ";
            }

            // INSERT INTO $this->table (name, description, status) VALUES ('category test', 'category test description', '1', 
            $sql = rtrim($sql, ", ");
            // INSERT INTO $this->table (name, description, status) VALUES ('category test', 'category test description', '1'

            $sql .= ")";
            // INSERT INTO $this->table (name, description, status) VALUES ('category test', 'category test description', '1')

            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            return $conn->insert_id;
        } catch (Exception $e) {
            return $e;
        }
    }
}

