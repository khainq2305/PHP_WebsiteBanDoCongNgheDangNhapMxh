<?php

namespace Src\Models\Client;
use src\models\BaseModel;

class SearchModel extends BaseModel

{

    public function search($keyword)
    {
        // $sql = "SELECT * FROM $this->table WHERE $this->id=?";
        // $conn = $this->_conn->connect();
        // $stmt = $conn->prepare($sql);
        
        $sql="SELECT * FROM products WHERE name LIKE ?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $searchTerm = "%" . $keyword . "%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
}
