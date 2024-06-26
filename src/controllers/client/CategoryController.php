<?php

namespace src\controllers\client;

use src\models\Client\CategoryModel;

class CategoryController
{
    public static function index()
    {
        $category = new CategoryModel;
        $result = $category->getAllCategory();

        if ($result !== false && $result->num_rows > 0) {
            $result = $result->fetch_all(MYSQLI_ASSOC);
            return $result;
        }
        return false;
    }
    public function getAllCategory() {
        $category = new CategoryModel;
        $result = $category->getAllCategory();
        return $result;
    }
}
