<?php

namespace src\controllers;

use src\helpers\services\ProvinceServiceAPI;
use src\models\ProvinceModel;

class ProvinceController
{

    private $ProvinceService;
    private $ProvinceModel;

    public function __construct()
    {
        $this->ProvinceService = new ProvinceServiceAPI;
        $this->ProvinceModel = new ProvinceModel();
    }

    public function insertProvince()
    {
        $results = $this->ProvinceService->getProvince();
        foreach ($results as $result) {
            $this->ProvinceModel->insertProvince($result);
        }
    }


    public function insertDistrict()
    {
        $results = $this->ProvinceService->getDistrict();
        foreach ($results as $result) {
            $this->ProvinceModel->insertDistrict($result);
        }
    }

    public function insertWard()
    {
        $districts = $this->ProvinceModel->getAllDistrict()->fetch_all(MYSQLI_ASSOC);
        $allWards = $this->ProvinceService->getWard($districts);

        $this->ProvinceModel->insertWard($allWards);
    }


}
