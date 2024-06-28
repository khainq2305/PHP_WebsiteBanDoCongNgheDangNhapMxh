<?php
namespace src\controllers\Client;

use src\models\admin\BrandModel;

use src\models\client\BrandModel as ClientBrandModel;
use src\models\client\Product;
use src\models\client\CategoryModel;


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
            $BrandModel = new ClientBrandModel;
            $brand = $BrandModel->getBrandByProductId($id);
            $result = $product->getOneProduct($id);
            
            $getProduct = $product->getProductRand();
            include 'src/views/client/product/index.php';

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
            include 'src/views/client/products/products.php';
        }else{
            include 'src/views/client/products/products.php';

        }
    }
    public function getProductByBrand()
    {
        if(isset($_GET['id']) && $_GET['id']){
            $id = $_GET['id'];
            $product = new Product();
            $brand = new ClientBrandModel();

            $getBrand= $brand->getOneBrand($id);

            $result = $product->getProductByBrand($id);
            include 'src/views/client/products/products-brand.php';
        }else{
            include 'src/views/client/products/products-brand.php';

        }
    }

   
}