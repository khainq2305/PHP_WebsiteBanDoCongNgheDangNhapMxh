<?php

namespace src\controllers\client;

use src\models\admin\BrandModel;

class BrandController
{
    private $BrandModel;

    public function __construct()
    {
        $this->BrandModel = new BrandModel();
    }

    public static function getAllBrands() {
        $BrandsModel = new BrandModel();
        $data = $BrandsModel->getAllBrand();
        return $data;
    }
}
