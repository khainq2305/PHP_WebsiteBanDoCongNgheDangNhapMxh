<?php

namespace src\controllers\client;

use src\models\client\Product;
use src\models\client\UserModel;
use src\models\ProvinceModel;

class CartController
{

    public static function index()
    {

        if (empty($_COOKIE['cart'])) {
            $result = false;
        } else {
            $productModel = new Product();

            $cookie_data = $_COOKIE['cart'];
            $cart_data = json_decode($cookie_data, true);
            // // echo "<pre>";
            // echo "<pre>";
            // var_dump($cart_data);
            foreach ($cart_data as  $key => $value) {
                $product_id = $value['product_id'];
                // var_dump($product_id);
                $result = $productModel->getOneProduct($product_id);
                // var_dump($result);
                $cart_data[$key]['data'] = $result;

                // var_dump($cart_data);
            }
            // echo "<pre>";

        }
        include './src/views/client/carts/cart.php';
    }

    public static function addToCart()
    {
        $productModel = new Product();
        if (isset($_POST['add-to-cart'])) {
            $product_id = $_POST['id'];

            if (isset($_COOKIE['cart'])) {
                // nếu đã tồn tại cookie cart thì lấy giá trị của cookie cart 
                // nếu đã tồn tại cookie cart thì lấy giá trị của cookie cart 
                $cookie_data = $_COOKIE['cart'];

                // chuyển string thành array 
                $cart_data = json_decode($cookie_data, true);
            } else {
                $cart_data = array();
            }

            $product_id_arr = array_column($cart_data, 'product_id');

            // echo "<pre>";
            // var_dump($product_id_arr);
            // kiểm tra product_id có tồn tại trong cookie cart chưa 
            if (in_array($product_id, $product_id_arr)) {
                foreach ($cart_data as $key => $value) {
                    // nếu có thì tăng có lượng sản phẩm 
                    if ($cart_data[$key]['product_id'] == $product_id) {
                        $cart_data[$key]['quantity'] = $cart_data[$key]['quantity'] + 1;
                    }
                }
            } else {
                // nếu chưa có thì thêm vào cookie cart 
                $product_array = array(
                    'product_id' => $product_id,
                    'quantity' => 1,
                );
                $cart_data[] = $product_array;
            }

            // chuyển array thành string để lưu vào cookie cart 
            $product_data = json_encode($cart_data);

            // lưu cookie 
            setcookie('cart', $product_data, time() +  3600 * 24 * 30 * 12);


            // sau khi lưu cookie thì phải chuyển trang/ load lại thì mới ăn cookie
            header('location: ?url=cart');
            // if ($results->num_rows) {

            //     $products = $results->fetch_all(MYSQLI_ASSOC);
            //     include './src/views/client/chithl-cart/list-products.php';
            // } else {
            //     echo 'Trong';
            // }
        } else {
        }
    }
    public static function updateCartItem()
    {
        $productModel = new Product();
        if (isset($_POST['update-cart-item'])) {
            $product_id = $_POST['id'];
            $quantity = $_POST['quantity'];

            if (isset($_COOKIE['cart'])) {
                // nếu đã tồn tại cookie cart thì lấy giá trị của cookie cart 
                // nếu đã tồn tại cookie cart thì lấy giá trị của cookie cart 
                $cookie_data = $_COOKIE['cart'];

                // chuyển string thành array 
                $cart_data = json_decode($cookie_data, true);
            } else {
                $cart_data = array();
            }

            $product_id_arr = array_column($cart_data, 'product_id');

            // kiểm tra product_id có tồn tại trong cookie cart chưa 
            if (in_array($product_id, $product_id_arr)) {
                foreach ($cart_data as $key => $value) {
                    // nếu có thì cập nhật số lượng = số lượng mà ng dùng submit
                    if ($cart_data[$key]['product_id'] == $product_id) {
                        $cart_data[$key]['quantity'] = $quantity;
                    }
                }
            } else {
                // nếu chưa có thì thêm vào cookie cart 
                $product_array = array(
                    'product_id' => $product_id,
                    'quantity' => 1,
                );
                $cart_data[] = $product_array;
            }

            // chuyển array thành string để lưu vào cookie cart 
            $product_data = json_encode($cart_data);

            // lưu cookie 
            setcookie('cart', $product_data, time() +  3600 * 24 * 30 * 12);


            // sau khi lưu cookie thì phải chuyển trang/ load lại thì mới ăn cookie
            header('location: ?url=add-to-cart');
            // if ($results->num_rows) {

            //     $products = $results->fetch_all(MYSQLI_ASSOC);
            //     include './src/views/client/chithl-cart/list-products.php';
            // } else {
            //     echo 'Trong';
            // }
        }
    }

    public static function deleteCartItem()
    {
        if (isset($_POST['delete-cart-item'])) {
            if (isset($_COOKIE['cart'])) {
                $cookie_data = $_COOKIE['cart'];
                $cart_data = json_decode($cookie_data, true);
                foreach ($cart_data as $key => $value) {
                    if ($cart_data[$key]['product_id'] == $_POST['id']) {
                        unset($cart_data[$key]);
                        $product_data = json_encode($cart_data);

                        setcookie("cart", $product_data, time() +  3600 * 24 * 30 * 12);
                    }
                }
            }
            header('location: ?url=cart');
        }
    }
    public static function deleteCart()
    {
        if (isset($_COOKIE['cart'])) {
            setcookie("cart", "", time() -  3600 * 24 * 30 * 12);
        }
        header('location: ?url=cart');
    }

    public static function checkout()
    {
        if (isset($_SESSION['User']['username']) && $_SESSION['User']['id'] && $_SESSION['User']['role']) {
            if (empty($_COOKIE['cart'])) {
                // $result = false;
                $_SESSION['cart']['error'] = 'Giỏ hàng trống';
                header('location: ?url=cart');
            } else {
                $productModel = new Product();

                $cookie_data = $_COOKIE['cart'];
                $cart_data = json_decode($cookie_data, true);
                // // echo "<pre>";
                // echo "<pre>";
                // var_dump($cart_data);
                foreach ($cart_data as  $key => $value) {
                    $product_id = $value['product_id'];
                    // var_dump($product_id);
                    $result = $productModel->getOneProduct($product_id);
                    // var_dump($result);
                    $cart_data[$key]['data'] = $result;

                    // var_dump($cart_data);
                }
                // echo "<pre>";

                $user = new UserModel();
                $province = new ProvinceModel();
                $user_data = $user->getOneUser($_SESSION['User']['id']);
                $province_data = $province->getNameAddress($user_data['ward_id']);

                // var_dump($user_data);
                // var_dump($_SESSION['User']['id']);
                if (empty($user_data)) {
                    header('location: ?url=cart');
                }
                include './src/views/client/payments/payment.php';
                // include './src/views/client/carts/checkout.php';
                // header('location: ?url=payment');
            }
        } else {
            header('location: ?url=login');
        }
    }
}
