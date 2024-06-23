<?php
namespace src\controllers\Client;

use src\models\Client\Product;
use src\models\Client\CategoryModel;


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
    public function indexProducts(){
        $status = 1;
        $product = new Product();
        $results = $product->getAllProduct($status);
        $data = $results->fetch_all(MYSQLI_ASSOC);
       
        
        if($results->num_rows > 0){
            include 'src/views/client/products/products.php';

        }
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
    
    
    public function getProductByCategory()
    {
        if(isset($_GET['id']) && $_GET['id']){
            $id = $_GET['id'];
            $product = new Product();
            $category = new CategoryModel();

            $getCategory = $category->getOneCategory($id);

            $result = $product->getProductByCategory($id);
            if($result){
                include 'src/views/client/products/products.php';
                echo'<pre>';
            }
        }else{
            include 'src/views/client/products/products.php';

        }
    }
}