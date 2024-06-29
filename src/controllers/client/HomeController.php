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

    public static function show2n() {
        include './src/views/client/product2n/product2n.php';
    }

    public static function showContact() {
        include './src/views/client/contact/contact.php';
    }

    public static function show404() {
        include './src/views/client/404.php';
    }

    public static function showSuccess() {
        include './src/views/client/success.php';
    }
}

