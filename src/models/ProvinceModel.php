<?php

namespace src\models;

use Exception;

class ProvinceModel extends BaseModel
{

    protected $table;

    public function insertProvince($data)
    {
        $this->table = 'provinces';
        return $this->create($data);
    }

    public function insertDistrict($data)
    {
        $this->table = 'districts';
        return $this->create($data);
    }


    public function insertWard($data)
    {
        $sql = 'INSERT INTO wards (id, name, district_id) VALUES (?, ?, ?)';
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);


        $stmt->bind_param('isi', $data['id'], $data['name'], $data['district_id']);
        $stmt->execute();


        $stmt->close();
    }

    public function getAllDistrict()
    {
        $this->table = 'districts';
        return $this->getAll();
    }


}
