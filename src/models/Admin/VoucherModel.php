<?php

namespace src\Models\Admin;

use Exception;
use src\models\BaseModel;
class VoucherModel extends BaseModel
{
    protected $table = "promotions";
    protected $id = 'id';

    public function getAllVoucher()
    {
        return $this->getAll();
    }

    public function getOneVoucher(int $id)
    {
        return $this->getOne($id);
    }

    public function createVoucher($data)
    {
        try {
            $this->create($data);
            return true;
        } catch(Exception $e) {
            return $e->getCode();
        }
    }

    public function deleteVoucher(int $id)
    {
        return $this->delete($id);
    }

    public function editVoucher(int $id, array $data)
    {
      return $this->update($id, $data);
    }
}
