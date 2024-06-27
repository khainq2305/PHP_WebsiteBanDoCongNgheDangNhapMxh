<?php

namespace src\models\client;

use src\models\BaseModel;

class OrderDetailModel extends BaseModel
{
    protected $table = 'order_details';
    protected $id = 'id';


    public function createOrderDetail($data)
    {
        return $this->create($data);
    }
}
