<?php

namespace src\controllers\Client;

use src\models\Client\Product;

class ProductController
{
    public static function index()
    {
        $status = 1;
        $product = new Product();
        $results = $product->getAllProduct($status);

        $data = $results->fetch_all(MYSQLI_ASSOC);
        return $data;
    }
}
