<?php

namespace src\controllers\client;

use src\controllers\client\BrandController;
use src\models\client\CategoryModel;
use src\controllers\client\CategoryController;

class HomeController{
    private $CategoryController;
    private $ProductController;
    private $BrandsController;
    public function __construct() {
        $this->CategoryController = new CategoryController;
        $this->ProductController = new ProductController();
        $this->BrandsController = new BrandController();
    }
    public static function index() {
        $data = ProductController::index();
        $result = CategoryController::index();
        $brands = BrandController::getAllBrands();
        include './src/views/client/home/index.php';
    }


}

