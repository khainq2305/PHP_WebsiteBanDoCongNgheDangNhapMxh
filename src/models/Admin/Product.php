<?php

namespace src\models\Admin;

use Exception;
use src\models\BaseModel;

class Product extends BaseModel
{
    protected $table = 'products';
    protected $id = 'id';

    public function getAllProduct($status)
    {
        $sql = "SELECT * FROM $this->table WHERE status = ?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            die("Chuẩn bị truy vấn thất bại: " . $conn->error);
        }

        $stmt->bind_param('i', $status);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        return $result;
        // return $this->getAll();
    }
    public function getOneProduct($id)
    {
        return $this->getOne($id);
    }
    public function deleteProduct($id)
    {
        try {
            $sql = "DELETE FROM $this->table WHERE $this->id=?";
            $conn = $this->_conn->connect();
            $stmt = $conn->prepare($sql);
    
            $stmt->bind_param('i', $id);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return $e->getCode();
        }
    }
    public function createProduct($data)  {
        // return $this->insertDataWithTimestamp($data);
        return $this->create($data);
    }
    public function getProductByName($name) {
        $sql = "SELECT * FROM $this->table WHERE name = ?";
       
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    public function updateProduct($id, $data)
    {
        return $this->update($id, $data);
    }
    public function getAllBrands()
{
    $sql = "SELECT * FROM brands";
    $conn = $this->_conn->connect();
    $result = $conn->query($sql);

    if ($result === false) {
        die("Lỗi truy vấn: " . $conn->error);
    }

    return $result->fetch_all(MYSQLI_ASSOC);
}

public function getAllCategories()
{
    $sql = "SELECT * FROM categories";
    $conn = $this->_conn->connect();
    $result = $conn->query($sql);

    if ($result === false) {
        die("Lỗi truy vấn: " . $conn->error);
    }

    return $result->fetch_all(MYSQLI_ASSOC);
}

  
}
