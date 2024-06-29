<?php

namespace src\models\admin;

use Exception;
use src\models\BaseModel;
class BrandModel extends BaseModel
{
    protected $table = "brands";
    protected $id = 'id';

    public function getAllBrand()
    {
        return $this->getAll();
    }

    public function getOneBrand(int $id)
    {
        return $this->getOne($id);
    }

    public function createBrand($data)
    {
        return $this->create($data);
    }

    public function deleteBrand(int $id)
    {
        return $this->delete($id);
    }

    public function editBrand(int $id, array $data)
    {
        $this->update($id, $data);
    }
}