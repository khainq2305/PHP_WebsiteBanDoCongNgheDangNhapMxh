<?php

namespace src\controllers\client;

use src\models\client\CategoryModel;
use src\controllers\client\CategoryController;

class HomeController{
    private $CategoryController;
    private $ProductController;
    
    public function __construct() {
        $this->CategoryController = new CategoryController;
        $this->ProductController = new ProductController();
    }
    public static function index() {
        $data = ProductController::index();
        $result = CategoryController::index();
        include './src/views/client/home/index.php';
    }
}

