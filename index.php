<?php
// var_dump($_SERVER['REQUEST_URI']);
session_start();
use src\controllers\Admin\ProductController;
use src\controllers\Client\ProductController as ClientProductController;

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


require('./vendor/autoload.php');

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

putenv('DB_HOST=' . $_ENV['DB_HOST']);
putenv('DB_USER=' . $_ENV['DB_USER']);
putenv('DB_NAME=' . $_ENV['DB_NAME']);
putenv('DB_PASSWORD=' . $_ENV['DB_PASSWORD']);



$url = isset($_GET['url']) ? $_GET['url'] : '';


if (strpos($_SERVER['REQUEST_URI'], '/admin') === false) {
    $pathViews = './src/views/client/';
    switch ($url) {
        case 'my-account':
            include $pathViews . 'profile/my-account.php';
            break;
        case 'my-account-change-password':
            include $pathViews . 'profile/change-password.php';
            break;
        case 'my-account-orders':
            include $pathViews . 'profile/orders.php';
            break;
        case 'my-account-address':
            include $pathViews . 'profile/address.php';
            break;
        case 'payment':
            include $pathViews . 'payments/payment.php';
            break;
        case 'profile':
            include $pathViews . 'profile/my-account.php';
            break;
            
        case 'product-detail-client':
            $product = new ClientProductController();
            $product->show();
            break;
        case 'cart':
            include $pathViews . 'carts/cart.php';
            break;
        case 'products':
            $productList = new ClientProductController();
            $productList->index();
            break;
        case 'register':
            include $pathViews . '/register.php';
            break;
        case 'login':
            include $pathViews . '/login.php';
            break;
        case 'home':
            include $pathViews . '/home/index.php';
            break;
        case 'contact':
            include $pathViews . '/contact/contact.php';
            break;
        case 'product2n':
            include $pathViews . '/product2n/product2n.php';
            break;
        default:
        $ProductController = new ClientProductController;
        $ProductController->index();
    }
} else {
    $pathViews = './src/views/admin/';
    switch ($url) {
        case 'orders-list':
            include $pathViews . 'pages/orders/orders.php';
            break;
        case 'vouchers-list':
            include $pathViews . 'pages/vouchers/vouchers.php';
            break;
        case 'products':
            $productList = new ProductController;
            $productList->index();
            break;
        case 'product-add':
            $product = new ProductController;
            $product->create();
            break;
        case 'product-store':
            $product = new ProductController;
            $product->store();
            break;
        
        case 'products-detail':
            $product = new ProductController;
            $product->show();
            break;
        case 'products-edit':
            $product = new ProductController;
            $product->edit();
            break;
        case 'products-update':
            $product = new ProductController;
            $product->update();
            break;
        case 'products-delete':
            $product = new ProductController;
            $product->delete();
            break;
        case 'brands-list':
            include $pathViews . 'pages/brands/brands.php';
            break;
        case 'dashboard':
            include $pathViews . 'index.php';
            break;
        case 'categories-list':
                include $pathViews . 'pages/Categories/categories.php';
                break;
        case 'users-list':
            include $pathViews . 'pages/Users/users.php';
            break;
        default:
            include $pathViews . 'index.php';

    }
}