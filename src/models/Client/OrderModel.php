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
    public function getAllOrderByUserId($id)
    {
        $sql = "SELECT orders.*, products.name 
        AS product_name, products.image 
        AS image_name, orders.price 
        as order_price, orders.status 
        as order_status , categories.name 
        as category_name FROM $this->table 
        join order_details on orders.id = order_details.order_id
        join products on order_details.product_id = products.id
         join categories on products.category_id = categories.id
         WHERE user_id= $id";
        $result = $this->_conn->connect()->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
