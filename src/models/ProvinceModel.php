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


    public function getNameAddress($id)
    {
        $sql = "SELECT 
        provinces.name AS province_name, 
        districts.name AS district_name, 
        wards.name AS ward_name
    FROM 
        wards
    JOIN 
        districts ON wards.district_id = districts.id
    JOIN 
        provinces ON districts.province_id = provinces.id
    WHERE 
        wards.id = ?";

        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();

    }
}
