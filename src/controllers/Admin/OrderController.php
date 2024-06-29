<?php

namespace src\controllers\admin;

use src\models\Admin\OrderModel;

class OrderController
{
    public static function index()
    {
        $orderModel = new OrderModel();
        $result = $orderModel->getAllOrders();

        if ($result !== false && $result->num_rows > 0) {
            $orders = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $orders = [];
        }

        include 'src/views/admin/pages/orders/orders.php';
    }

    public static function show($id)
    {
            $orderModel = new OrderModel();
            $orderData = $orderModel->getOrderById($id);

            if ($orderData) {
                include 'src/views/admin/pages/orders/order-detail.php';
            } else {
                echo '<script>alert("Không tìm thấy đơn hàng"); window.location.href = "?url=orders";</script>';
            }
    }

    public static function edit($id)
    {
            $orderModel = new OrderModel();
            $orderData = $orderModel->getOrderById($id);

            if ($orderData) {
                include 'src/views/admin/pages/orders/order-edit.php';
            } else {
                echo '<script>alert("Không tìm thấy dữ liệu"); window.location.href = "?url=orders";</script>';
            }
    }
    public static function update()
    {
            $id = $_POST['id'];
            $orderModel = new OrderModel();
            $orderData = $orderModel->getOrderById($id);

            if (!$orderData) {
                echo "<script>alert('Invalid order ID.'); window.location.href = '?url=orders';</script>";
                exit;
            }

            if (isset($_POST['submit'])) {
                // Kiểm tra các trường dữ liệu từ form
                $email = isset($_POST['email']) ? trim($_POST['email']) : '';
                $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
                $address = isset($_POST['address']) ? trim($_POST['address']) : '';
                $status = isset($_POST['status']) ? $_POST['status'] : '';

                $emailError = $phoneError = $addressError = $statusError = '';
                $isValid = true;

                if (empty($email)) {
                    $emailError = 'Vui lòng nhập email.';
                    $isValid = false;
                }
                if (empty($phone)) {
                    $phoneError = 'Vui lòng nhập số điện thoại.';
                    $isValid = false;
                }
                if (empty($address)) {
                    $addressError = 'Vui lòng nhập địa chỉ.';
                    $isValid = false;
                }
                if (empty($status)) {
                    $statusError = 'Vui lòng chọn trạng thái.';
                    $isValid = false;
                }

                if (!$isValid) {
                    include 'src/views/admin/pages/orders/order-edit.php';
                    exit;
                }

                $orderData = [
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'status' => $status
                ];

                $result = $orderModel->updateOrder($id, $orderData);

                if ($result) {
                    echo "<script>alert('Cập nhật thành công!'); window.location.href = '/admin/orders';</script>";
                    exit();
                } else {
                    echo "<script>alert('Cập nhật thất bại'); window.location.href = '/admin/orders';</script>";
                }
            } else {
                echo "<script>alert('Form submission failed');</script>";
            }
    }


    public static function destroy($id)
    {
            $orderModel = new OrderModel();
            $result = $orderModel->deleteOrder($id);

            if ($result) {
                echo '<script>alert("Xóa đơn hàng thành công"); window.location.href = "/admin/orders";</script>';
                exit();
            } else {
                echo '<script>alert("Xóa đơn hàng thất bại"); window.location.href = "/admin/orders";</script>';
                exit();
            }
    }

}
