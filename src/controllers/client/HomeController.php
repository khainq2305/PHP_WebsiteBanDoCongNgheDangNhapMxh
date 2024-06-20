<?php

namespace src\controllers\client;

use src\models\client\CategoryModel;
use src\controllers\client\CategoryController;

class HomeController{
    private $CategoryModel;
    private $CategoryController;
    public function __construct() {
        $this->CategoryModel = new CategoryModel();
        $this->CategoryController = new CategoryController;
    }
    public static function index() {
        $result = CategoryController::index();
        include './src/views/client/home/index.php';
    }
}

