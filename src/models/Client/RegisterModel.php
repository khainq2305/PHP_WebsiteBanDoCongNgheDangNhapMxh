<?php

namespace src\models\client;

use src\models\BaseModel;


class RegisterModel extends BaseModel
{
    protected $table = 'users';


    public function register($data)
    {
        return $this->create($data);
    }
}
