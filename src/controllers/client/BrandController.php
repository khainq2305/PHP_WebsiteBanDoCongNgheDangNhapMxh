<?php
namespace src\Controllers\client;

use src\Models\Admin\BrandModel;

class BrandController
{
    private $BrandModel;

    public function __construct()
    {
        $this->BrandModel = new BrandModel();
    }
    public function indexBrand()
    {

        $data = $this->BrandModel->getAllBrand();
        if ($data->num_rows > 0) {
            include './src/views/client/home/index.php';
        } else {

        }
    }
}