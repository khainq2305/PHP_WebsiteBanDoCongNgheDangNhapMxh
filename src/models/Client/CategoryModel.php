<?php

namespace src\models\client;

use src\models\BaseModel;

class CategoryModel extends BaseModel{
    protected $table = 'categories';
    protected $id = 'id';

    public function getAllCategory()
    {
        return parent::getAll();
    }
    public function getOneCategory($id)
    {
        return $this->getOne($id);
    }
}