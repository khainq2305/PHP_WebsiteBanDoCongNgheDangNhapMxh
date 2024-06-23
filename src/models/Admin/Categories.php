<?php

namespace src\models\Admin;

use src\models\BaseModel;
use mysqli;

class Categories extends BaseModel
{
    protected $table = 'categories';
    protected $id = 'id';

    public function getAllCategories()
    {
        return parent::getAll();
    }
    public function getOneCategories($id)
    {
        return $this->getOne($id);
    }
    public function deleteCategories($id)
    {
        return parent::delete($id);
    }
    public function updateCategories($id, $data)
    {
        try {
            $categoriesData = [
                'id' => $data['id'],
                'name' => $data['name'],
                'description' => $data['description'],
                'status' => $data['status'],
            ];
            return $this->update($id, $categoriesData);
        } catch (\Exception $e) {
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }

    public function createCategories($data)
    {
        return $this->create($data);
    }
}
