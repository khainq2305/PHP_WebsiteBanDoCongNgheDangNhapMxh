<?php

namespace src\models\client;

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
        return $this->delete($id);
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
        // return $this->insertDataWithTimestamp($data);
      
        return $this->update($id, $data);
    }
    public function getProductByCategory($id){
        $sql = "SELECT * FROM $this->table WHERE category_id = ?";
       
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getProductByBrand($id){
        $sql = "SELECT * FROM $this->table WHERE brand_id = ?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function getProductRand(){
        $sql= "SELECT * FROM $this->table ORDER BY RAND() LIMIT 4 ";
        $result = $this->_conn->connect()->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);

    }
    public function getAllProductByStatus()
    {
        return $this->getAllByStatus();
    }
    

}
