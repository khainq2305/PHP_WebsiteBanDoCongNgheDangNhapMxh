<?php

namespace src\models\Admin;

use src\models\BaseModel;

class OrderModel extends BaseModel
{
    protected $tableOrders = 'orders';
    protected $tableOrderDetails = 'order_details';

    public function getAllOrders()
    {
        $sql = "SELECT * FROM $this->tableOrders";
        $result = $this->_conn->connect()->query($sql);
        return $result;
    }


    public function getOrderById(int $id)
    {
        $sql = "SELECT * FROM $this->tableOrders WHERE id = ?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            $orderDetails = $this->getOrderDetailsByOrderId($id);
            $result['details'] = $orderDetails;
        }

        return $result;
    }

    public function getOrderDetailsByOrderId(int $orderId)
    {
        $sql = "SELECT od.product_id,
                       p.name AS product_name,
                       od.price,
                       od.quantity
                FROM $this->tableOrderDetails od
                INNER JOIN products p ON od.product_id = p.id
                WHERE od.order_id = ?";
                
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        return $result;
    }
    
    public function updateOrder(int $orderId, array $orderData)
    {
        try {
            $conn = $this->_conn->connect();
            $conn->begin_transaction();

            // Cập nhật thông tin trong bảng orders
            $updateOrderSql = "UPDATE $this->tableOrders SET email = ?, phone = ?, address = ?, status = ? WHERE id = ?";
            $stmt = $conn->prepare($updateOrderSql);
            $stmt->bind_param("sssii", $orderData['email'], $orderData['phone'], $orderData['address'], $orderData['status'], $orderId);
            $stmt->execute();

            $conn->commit();
            return true;
        } catch (\Exception $e) {
            $conn->rollback();
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }

    public function deleteOrder(int $orderId)
    {
        try {
            $conn = $this->_conn->connect();
            $conn->begin_transaction();

            // Xóa dữ liệu từ bảng order_details trước
            $deleteDetailSql = "DELETE FROM $this->tableOrderDetails WHERE order_id = ?";
            $stmt = $conn->prepare($deleteDetailSql);
            $stmt->bind_param("i", $orderId);
            $stmt->execute();

            // Sau đó xóa dữ liệu từ bảng orders
            $deleteOrderSql = "DELETE FROM $this->tableOrders WHERE id = ?";
            $stmt = $conn->prepare($deleteOrderSql);
            $stmt->bind_param("i", $orderId);
            $stmt->execute();

            $conn->commit();
            return true;
        } catch (\Exception $e) {
            $conn->rollback();
            echo 'Lỗi xảy ra: ' . $e->getMessage();
            return false;
        }
    }

}
