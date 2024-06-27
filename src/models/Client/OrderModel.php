<?php

namespace src\models\client;

use src\models\BaseModel;

class OrderModel extends BaseModel
{
    protected $table = 'orders';
    protected $id = 'id';


    public function createOrder($data)
    {
        return $this->createReturnId($data);
    }
}
