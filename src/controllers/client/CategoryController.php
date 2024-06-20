<?php

namespace src\Controllers\Client;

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
        } else {
            echo "Không có dữ liệu hoặc xảy ra lỗi trong quá trình truy vấn.";
        }
        return false;
    }
    public function getAllCategory() {
        $category = new CategoryModel;
        $result = $category->getAllCategory();
        return $result;
    }
}
