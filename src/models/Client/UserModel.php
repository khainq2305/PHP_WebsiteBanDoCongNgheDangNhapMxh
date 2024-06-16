<?php

namespace Src\Models\Client;

use src\models\BaseModel;

class UserModel extends BaseModel {
    protected $table = "users";

    private $id = "user_id";

    public function updatePassword() {
    }
}

?>