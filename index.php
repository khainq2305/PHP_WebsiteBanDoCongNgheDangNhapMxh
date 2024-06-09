<?php
// var_dump($_SERVER['REQUEST_URI']);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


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
            
        case 'product':
            include $pathViews . 'product/index.php';
            break;
        case 'cart':
            include $pathViews . 'carts/cart.php';
            break;
        case 'products':
            include $pathViews . '/products/products.php';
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
            include $pathViews . 'home/index.php';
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
        case 'products-list':
            include $pathViews . 'pages/products/products.php';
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