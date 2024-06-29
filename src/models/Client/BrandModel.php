<?php

namespace src\models\client;

use src\models\BaseModel;

class BrandModel extends BaseModel
{


    protected $table = 'brands';
    protected $id = 'id';


    public function getBrandByProductId($id)
    {
        $sql = "SELECT products.*, brands.name AS brand_name FROM brands JOIN products ON products.brand_id = brands.id WHERE products.id = $id";
        $conn = $this->_conn->connect();
        $result = $conn->query($sql);
        return $result->fetch_assoc();
    }
    public function getOneBrand($id)
    {
        return $this->getOne($id);
    }
}
