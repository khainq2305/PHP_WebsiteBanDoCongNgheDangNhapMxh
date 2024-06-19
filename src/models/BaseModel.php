<?php

namespace src\models;

use src\interfaces\CrudInterface;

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

    }
    public function update(int $id, array $data)
    {
        $sql = "UPDATE $this->table SET ";
        foreach ($data as $key => $value) {
            $sql .= "$key='$value', ";
        }
        $sql = rtrim($sql, ", ");
        $sql .= " WHERE $this->id=$id";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        return $stmt->execute();
    }
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM $this->table WHERE $this->id=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
    
        if ($stmt === false) {
            echo "Error preparing statement: " . $conn->error;
            return false;
        }
    
        $stmt->bind_param('i', $id);
    
        if ($stmt->execute()) {
            return true;
        } else {
            echo "Error executing statement: " . $stmt->error;
            return false;
        }
    }

    public function login($username, $password) {
        $sql = "SELECT * FROM $this->table WHERE username=? AND password=?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);

        $stmt->bind_param('ss', $username, $password);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
