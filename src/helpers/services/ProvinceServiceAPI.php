<?php

namespace src\helpers\services;
use src\models\ProvinceModel;

class ProvinceServiceAPI {

    private $ProvinceModel;
    public function __construct() {
        $this->ProvinceModel = new ProvinceModel();
    }
    public function getProvince() {
        $url = 'https://vapi.vnappmob.com/api/province/';
        $data = file_get_contents($url);
        $provinces = json_decode($data, true);
        foreach($provinces['results'] as $province) {
            $result[] = [
                'id' => $province['province_id'],
                'name' => $province['province_name']
            ];
        };
        return $result;
    }


    public function getDistrict() {
        $provinces = $this->getProvince();
        foreach($provinces as $province) {
            $url = "https://vapi.vnappmob.com/api/province/district/" . $province['id'];
            $data = file_get_contents($url);
            $districtsFetch = json_decode($data, true);
            $districtsFetch = $districtsFetch['results'];

            foreach($districtsFetch as $district) {
                $districts[] = [
                    'id' => $district['district_id'],
                    'name' => $district['district_name'],
                    'province_id' => $province['id']
                ];
            }
        }
        return $districts;
    }

    public function getWard($districts) {
        $allWards = []; 
    
        foreach($districts as $district) {
            $url = "https://vapi.vnappmob.com/api/province/ward/" . $district['id'];
            $data = file_get_contents($url);
            $wardFetch = json_decode($data, true);
            $wards = $wardFetch['results']; 
    
            foreach($wards as $ward) {

                $allWards[] = [
                    'id' => $ward['ward_id'],
                    'name' => $ward['ward_name'],
                    'district_id' => $district['id']
                ];
            }
        }
        return $this->ProvinceModel->insertWard($allWards);
    }

}