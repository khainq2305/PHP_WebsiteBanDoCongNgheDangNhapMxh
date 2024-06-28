<?php
// var_dump($_SERVER['REQUEST_URI']);
use src\controllers\client\CartController;
use src\Controllers\Client\SearchController;
use src\Controllers\Client\CategoryController;
use src\controllers\client\ForgotPasswordController;
use src\controllers\client\GoogleLoginController;
use src\controllers\client\LoginController;
use src\controllers\client\RegisterController;
use src\controllers\client\HomeController;
use src\controllers\admin\VoucherController;
use src\controllers\client\UserController;
use src\controllers\admin\ProductController;
use src\controllers\client\ProductController as ClientProductController;
use src\models\Database;
use src\controllers\admin\BrandController;
use src\controllers\client\BrandController as clientBrandController;


ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

use src\controllers\Admin\UserController as AdminUserController;

use src\controllers\admin\CategoriesController as CategoriesController;
use src\controllers\client\OrderController;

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
    session_name('client');
    session_start();
    $Category = new CategoryController;
    $categoryData = $Category->getAllCategory();
    if (isset($Category) && !empty($Category)) {
        $GLOBALS['category'] = $categoryData;
    }
    switch ($url) {
        case 'my-account':
            include $pathViews . 'profile/my-account.php';
            break;
        case 'my-account-orders':
            OrderController::show($id);

            break;
        case 'my-account-address':
            $UserController = new UserController;
            $UserController->showChangeAddressPage();
            break;
        case 'profile':
            src\controllers\client\UserController::edit();
            break;
        case 'profile-update':
            src\controllers\client\UserController::update();
            break;
        case 'my-account-change-password':
            src\controllers\client\UserController::changePasswordform();
            break;
        case 'my-account-change-password-action':
            src\controllers\client\UserController::changePassword();
            break;

        case 'product-detail-client':
            $product = new ClientProductController();
            $product->show();
            break;
        case 'cart':
            CartController::index();
            break;
        case 'cart-add':
            CartController::addToCart();
            break;
        case 'delete-all-cart':
            CartController::deleteCart();
            break;
        case 'update-cart':
            CartController::updateCartItem();
            break;
        case 'delete-cart-item':
            CartController::deleteCartItem();
            break;
        case 'products':
            $productList = new ClientProductController();
            $productList->getProductByCategory();
            break;
        case 'products-brand':
            $productList = new ClientProductController();
            $productList->getProductByBrand();
            break;
        case 'register':
            $RegisterModel = new RegisterController;
            $RegisterModel->index();
            break;
        case 'register-submit':
            $RegisterModel = new RegisterController;
            $RegisterModel->register();
            break;
        case 'login':
            $UserController = new LoginController;
            $UserController->index();
            break;
        case 'login-submit':
            $UserController = new LoginController;
            $UserController->login();
            break;
        case 'logged-google':
            $GoogleLoginController = new GoogleLoginController();
            $GoogleLoginController->access();
            break;
        case 'google-login':
            $GoogleLoginController = new GoogleLoginController();
            $GoogleLoginController->login();
            break;
        case 'logout':
            $LoginController = new LoginController();
            $LoginController->logout();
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
        case 'new-address':
            $UserController = new UserController;
            $UserController->changeAddress();
            break;

        case 'delete-address':
            $UserController = new UserController;
            $UserController->deleteUserAddress();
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
        case 'search':
            $search = new src\Controllers\Client\SearchController;
            $search->search();
            break;
        case 'checkout':
            CartController::checkout();
            break;
        case 'order':
            OrderController::store();
            break;
        case 'order-list':
            OrderController::index();
            break;
        default:
            HomeController::index();
            break;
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
            $BrandController = new BrandController;
            $BrandController->index();
            break;
        case 'dashboard':
            include $pathViews . 'index.php';
            break;
        case 'categories-list':
            include $pathViews . 'pages/Categories/categories.php';
            break;
        case 'users':
            AdminUserController::index();
            break;
        case 'users-store':
            AdminUserController::store();
            break;
        case 'users-edit':
            AdminUserController::edit();
            break;
        case 'users-update':
            AdminUserController::update();
            break;
        case 'users-delete':
            AdminUserController::destroy();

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

        case 'categories':
            $CategoriesController = new CategoriesController();
            $CategoriesController->index();
            break;

        case 'create-categories':
            $CategoriesController = new CategoriesController();
            $CategoriesController->create();
            break;

        case 'store-categories':
            $CategoriesController = new CategoriesController();
            $CategoriesController->store();
            break;

        case 'edit-categories':
            $CategoriesController = new CategoriesController();
            $CategoriesController->edit();
            break;

        case 'update-categories':
            $CategoriesController = new CategoriesController();
            $CategoriesController->update();
            break;

        case 'delete-categories':
            $CategoriesController = new CategoriesController();
            $CategoriesController->destroy();
            break;
        default:
            include $pathViews . 'index.php';
    }
}
