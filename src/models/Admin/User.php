<?php

namespace src\models\Admin;

use src\models\BaseModel;
use mysqli;

class User extends BaseModel
{
    protected $table = 'users';
    protected $id = 'id';

    public function getAllUser()
    {
        return parent::getAll();
    }
    public function getOneUser($id)
    {
        return $this->getOne($id);
    }
    public function deleteUser($id)
    {
        return parent::delete($id);
    }
    public function updateUser($id, $data)
    {
        try {
            $userData = [
                'firstName' => $data['firstName'],
                'lastName' => $data['lastName'],
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'district_id' => $data['district_id'],
                'province_id' => $data['province_id'],
                'address' => $data['address']

            ];

            return $this->update($id, $userData);
        } catch (\Exception $e) {
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }

    public function createUser($data)
    {
        try {
            $userData = [
                'firstName' => $data['firstName'],
                'lastName' => $data['lastName'],
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'district_id' => $data['district_id'],
                'province_id' => $data['province_id'],
                'address' => $data['address']
            ];

            return $this->create($userData);
        } catch (\Exception $e) {
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }
}