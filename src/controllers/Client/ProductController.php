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

    // hiển thị giao diện form thêm
   
    // hiển thị chi tiết
    public function show()
    {
        if(isset($_GET['id']) && $_GET['id']){
            $id = $_GET['id'];
            $product = new Product();
            $result = $product->getOneProduct($id);
            include 'src/views/client/product/index.php';
            // var_dump($result);
        }else{
            include 'src/views/client/product/index.php';
        }
    }

    // hiển thị giao diện form chỉnh sửa

    
}