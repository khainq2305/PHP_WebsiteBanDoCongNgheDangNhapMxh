<?php
// var_dump($_SERVER['REQUEST_URI']);
use src\Controllers\Client\ForgotPasswordController;
use src\controllers\TestController;
use src\models\Database;
use src\Controllers\Admin\VoucherController;
use src\Controllers\Client\UserController;
use src\Controllers\Admin\BrandController;


use src\Models\Client\HomeController;

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


require ('./vendor/autoload.php');

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

putenv('DB_HOST=' . $_ENV['DB_HOST']);
putenv('DB_USER=' . $_ENV['DB_USER']);
putenv('DB_NAME=' . $_ENV['DB_NAME']);
putenv('DB_PASSWORD=' . $_ENV['DB_PASSWORD']);



$url = isset($_GET['url']) ? $_GET['url'] : '';

if (strpos($_SERVER['REQUEST_URI'], '/admin') === false) {
    $pathViews = './src/views/client/';
    session_name('client');
    session_start();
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
            $UserController = new UserController;
            $UserController->index();
            break;
        case 'login-submit':
            $UserController = new UserController;
            $UserController->login();
            break;
        case 'home':
            $HomeController = new HomeController();
            $HomeController->index();
            break;
        case 'contact':
            include $pathViews . '/contact/contact.php';
            break;
        case 'product2n':
            include $pathViews . '/product2n/product2n.php';
            break;
        case 'forgot-password':
            $ForgotPasswordController = new ForgotPasswordController;
            $ForgotPasswordController->index();
            break;
        case 'reset-password':
            $ForgotPasswordController = new ForgotPasswordController;
            $ForgotPasswordController->sendMail();
            break;
        case 'new-password':
            $ForgotPasswordController = new ForgotPasswordController;
            $ForgotPasswordController->changePassword();
            break;
        case '404';
            include $pathViews . '/404.php';
            break;
        case 'new-password-changed':
            $ForgotPasswordController = new ForgotPasswordController;
            $ForgotPasswordController->updatePassword();
            break;
        case 'changed-success':
            include $pathViews . 'success.php';
            break;
        default:
            $BrandController = new src\Controllers\client\BrandController;
            $BrandController->indexBrand();
    }
} else {
    $pathViews = './src/views/admin/';
    session_name('admin');
    session_start();
    switch ($url) {
        case 'orders-list':
            include $pathViews . 'pages/orders/orders.php';
            break;
        case 'vouchers-list':
            $VoucherController = new VoucherController;
            $VoucherController->index();
            break;
        case 'products-list':
            include $pathViews . 'pages/products/products.php';
            break;
        case 'brands-list':
            $BrandController = new BrandController;
            $BrandController->index();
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
        case 'add-Brand':
            $BrandController = new BrandController;
            $BrandController->addBrand();
            break;
        case 'edit-Brand':
            $BrandController = new BrandController;
            $BrandController->editBrand();
            break;
        case 'update-Brand':

            $BrandController = new BrandController;
            $BrandController->updateBrand();
            break;
        case 'delete-Brand':
            $BrandController = new BrandController;
            $BrandController->deleteBrand();
            break;
        case 'add-voucher':
            $VoucherController = new VoucherController;
            $VoucherController->add();
            break;
        case 'delete-voucher':
            $VoucherController = new VoucherController;
            $VoucherController->deleteVoucher();
            break;
        case 'edit-voucher':
            $VoucherController = new VoucherController();
            $VoucherController->editVoucher();
            break;
        case 'edit-voucher-submit':
            $VoucherController = new VoucherController();
            $VoucherController->editHandle();
            break;
        default:
            include $pathViews . 'index.php';
    }
}
