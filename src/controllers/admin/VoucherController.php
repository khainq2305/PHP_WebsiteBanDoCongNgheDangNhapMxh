<?php

namespace src\Controllers\Admin;

use src\Models\Admin\VoucherModel;

class VoucherController
{
    private $VoucherModel;
    public function __construct()
    {
        $this->VoucherModel = new VoucherModel();
    }
    public function index()
    {
        $data = $this->VoucherModel->getAllVoucher();
        include './src/views/admin/pages/vouchers/vouchers.php';
    }


    public function add()
    {
        if (isset($_POST['submit'])) {
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $data = [
                'name' => $_POST['name'],
                'code' => $_POST['code'],
                'discountRate' => $_POST['discount-price'],
                'maxDiscount' => $_POST['discount-max'],
                'dueAt' => $_POST['expired-date'],
                'status' => $_POST['status'],
            ];


            $empty = array_filter($data, function ($value) {
                return empty($value);
            });

            if (count($empty) > 0) {
                $_SESSION['voucher']['error'] = 'Vui lòng nhập đầy đủ thông tin và hợp lệ!';
                header('Location: /admin?url=vouchers-list');
                exit;
            } else {
                $now = date('Y-m-d') . "T" . date("H:i:s");
                $inputDate = $_POST['expired-date'];
                if ($now > $inputDate) {
                    $_SESSION['voucher']['error'] = "Thời gian không hợp lệ";
                    header('Location: /admin?url=vouchers-list');
                    exit;
                }
                if ($this->VoucherModel->createVoucher($data) === true) {
                    $_SESSION['voucher']['success'] = 'Đã thêm mới voucher thành công';
                    header('Location: /admin?url=vouchers-list');
                    exit;
                } else {
                    if ($this->VoucherModel->createVoucher($data) === 1062) {
                        $_SESSION['voucher']['error'] = "Voucher đã tồn tại";
                        header('Location: /admin?url=vouchers-list');
                    };
                };
            }
        }
    }


    public function deleteVoucher()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if ($this->VoucherModel->deleteVoucher($id)) {
                $_SESSION['voucher']['successDelete'] = 'Xóa thành công';
                header('location: /admin?url=vouchers-list');
            } else {
                $_SESSION['voucher']['failDelete'] = 'Xóa Thất bại';
                header('location: /admin?url=vouchers-list');
            }
        }
    }

    public function editVoucher()
    {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $data = $this->VoucherModel->getOneVoucher($id);
            include './src/views/admin/pages/vouchers/voucher-edit.php';
        }
    }

    public function editHandle()
    {
        if (isset($_POST['submit']) && !empty($_POST['id'])) {
            $id = $_POST['id'];
            $data = [
                'name' => $_POST['name'],
                'code' => $_POST['code'],
                'discountRate' => $_POST['discount-price'],
                'maxDiscount' => $_POST['discount-max'],
                'dueAt' => $_POST['expired-date'],
                'status' => $_POST['status'],
            ];
            $empty = array_filter($data, function ($value) {
                return empty($value);
            });

            if (count($empty) > 0) {
                $_SESSION['voucher']['error'] = 'Vui lòng nhập đầy đủ thông tin và hợp lệ!';
                header('Location: /admin?url=vouchers-list');
                exit;
            } else {
                if ($this->VoucherModel->editVoucher($id, $data) === true) {
                    $_SESSION['voucher']['success'] = 'Đã sửa voucher thành công';
                    header('Location: /admin?url=vouchers-list');
                    exit;
                } else {
                    $error = $this->VoucherModel->editVoucher($id, $data);
                    if ($error['ErrorCode'] == 1062) {
                        $_SESSION['voucher']['error'] = 'Voucher đã tồn tại trong hệ thống';
                        header('Location: /admin?url=vouchers-list');
                    }
                };
            }
        }
    }
}
