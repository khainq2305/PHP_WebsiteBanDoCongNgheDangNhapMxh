<?php

namespace src\controllers\client;

use Google\Service\IDS\IdsEmpty;
use src\models\client\OrderDetailModel;
use src\models\client\OrderModel;
use src\models\client\Product;
use src\models\client\UserModel;

class OrderController
{

    public static function index()
    {   
        $id = $_SESSION['User']['id'];
        $order = new OrderModel();
        $result = $order->getAllOrderByUserId($id);
        // if($result->num_rows > 0){
        include './src/views/client/profile/orders.php';

        // }   
    }
    public static function show($id){
        $order = new OrderModel();
        $result = $order->getAllOrderByUserId($id);
        include './src/views/client/profile/orders.php';

    } 
    public static function store()
    {
        if (isset($_SESSION['User']['username']) && $_SESSION['User']['id'] && $_SESSION['User']['role']) {
            if (empty($_COOKIE['cart'])) {
                // $result = false;
                echo 'Gio hang trong';
            } else {
                $name = $_POST['name'];
                $phone = $_POST['phone'];
                $email = $_POST['email'];
                $address = $_POST['address'];
                $price = $_POST['price'];
                $user_id = $_SESSION['User']['id'];
                $data = [
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'address' => $address,
                    'price' => $price,
                    'user_id' => $user_id
                ];
                foreach($data as $key=>$value) {
                    if(empty($value)) {
                        $_SESSION['checkout']['error'] = 'Vui lòng điền đầy đủ thông tin';
                        header('location: /checkout');
                        exit();
                    }
                }
                if (!ctype_digit($data['phone'])) {
                    $_SESSION['checkout']['error'] = 'Số điện thoại không hợp lệ';
                    header('location: /checkout');
                    exit();
                  }

                $order = new OrderModel();
                $result = $order->createOrder($data);
                // var_dump($result->insert_id);
                // var_dump($result);
                if (gettype($result) == 'integer') {
                    $order_id = $result;

                    $cookie_data = $_COOKIE['cart'];
                    $cart_data = json_decode($cookie_data, true);
                    // // echo "<pre>";
                    // echo "<pre>";
                    // var_dump($cart_data);
                    $order_detail = new OrderDetailModel();
                    $product = new Product();
                    foreach ($cart_data as  $key => $value) {

                        $product_id = $value['product_id'];
                        $quantity = $value['quantity'];
                        $product_data = $product->getOneProduct($product_id);
                        $price = $product_data['priceAfterSale'];
                        $data = [
                            'order_id' => $order_id,
                            'product_id' => $product_id,
                            'quantity' => $quantity,
                            'price' => $price,
                        ];

                        $order_detail_result = $order_detail->createOrderDetail($data);
                        // var_dump($order_detail_result);
                    }
                    // echo "<pre>";
                    if (isset($_COOKIE['cart'])) {
                        setcookie("cart", "", time() -  3600 * 24 * 30 * 12);
                    }
                    header('location: /my-account/orders-list');
                }
            }
            include './src/views/client/payments/payment.php';
        } else {
            // echo 'chua dang nhap';
            header('location: /login');
        }
    }


    public function showOrders() {
        if(isset($_SESSION['User']['id'])){
            include './src/views/client/profile/orders.php';
        } else {
            header('location: /login');
        }
    }
}
