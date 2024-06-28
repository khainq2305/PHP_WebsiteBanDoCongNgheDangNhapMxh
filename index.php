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

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

use src\controllers\Admin\UserController as AdminUserController;

use src\controllers\admin\CategoriesController as CategoriesController;
use src\controllers\client\OrderController;
use src\Route;

require('./vendor/autoload.php');

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

putenv('DB_HOST=' . $_ENV['DB_HOST']);
putenv('DB_USER=' . $_ENV['DB_USER']);
putenv('DB_NAME=' . $_ENV['DB_NAME']);
putenv('DB_PASSWORD=' . $_ENV['DB_PASSWORD']);
putenv('APP_URL=' . $_ENV['APP_URL']);

if ($_SERVER['REQUEST_URI'] === '/') {
    header('location: /home');
}
if ($_SERVER['REQUEST_URI'] == '/admin') {
    header('location: /admin/dashboard');
}

    if (strpos($_SERVER['REQUEST_URI'], '/admin') === false) {
    session_name('client');

    session_start();
    $Category = new CategoryController;
    $categoryData = $Category->getAllCategory();
    if (isset($Category) && !empty($Category)) {
        $GLOBALS['category'] = $categoryData;
    }
    
    Route::get('/home', "src\controllers\client\HomeController@index");
    Route::get('/login', 'src\controllers\client\LoginController@index');
    Route::get('/register', 'src\controllers\client\RegisterController@index');
    Route::get('/forgot-password', 'src\controllers\client\ForgotPasswordController@index');
    Route::get('/2n-product', 'src\controllers\client\HomeController@show2n');
    Route::get('/contact', 'src\controllers\client\HomeController@showContact');
    Route::get('/cart', 'src\controllers\client\CartController@index');
    Route::get('/my-account', 'src\controllers\client\UserController@edit');
    Route::get('/404', 'src\controllers\client\HomeController@show404');
    Route::get('/my-account/change-password', 'src\controllers\client\UserController@showChangePassword');
    Route::get('/my-account/change-address', 'src\controllers\client\UserController@showChangeAddressPage');
    Route::get('/logout', 'src\controllers\client\LoginController@logout');
    Route::get('/my-account/orders-list','src\controllers\client\OrderController@showOrders');
    Route::get('/products/{id}', 'src\controllers\client\ProductController@getProductByCategory');
    Route::get('/my-account/delete-address', 'src\controllers\client\UserController@deleteUserAddress');
    Route::get('/checkout', 'src\controllers\client\CartController@checkout');
    Route::get('/login-google', 'src\controllers\client\GoogleLoginController@login');
    Route::get('/new-password', 'src\controllers\client\ForgotPasswordController@changePassword');
    Route::get('/change-success', 'src\controllers\client\HomeController@showSuccess');
    Route::get('/product-detail/{id}', 'src\controllers\client\ProductController@show');

    Route::post('/search', 'src\controllers\client\SearchController@search');
    Route::post('/update-password', 'src\controllers\client\ForgotPasswordController@updatePassword');
    Route::post('/reset-password', 'src\controllers\client\ForgotPasswordController@sendMail');
    Route::post('/order', 'src\controllers\client\OrderController@store');
    Route::post('/change-user-address', 'src\controllers\client\UserController@changeAddress');
    Route::post('/new-address', 'src\controllers\client\UserController@changeAddress');
    Route::post('/update-information', 'src\controllers\client\UserController@update');
    Route::post('/delete-all-cart', 'src\controllers\client\CartController@deleteCart');
    Route::post('/login-submit', 'src\controllers\client\LoginController@login');
    Route::post('/register-submit', 'src\controllers\client\RegisterController@register');
    Route::post('/add-to-cart', 'src\controllers\client\CartController@addToCart');
    Route::post('/update-cart', 'src\controllers\client\CartController@updateCartItem');
    Route::post('/delete-cart-item', 'src\controllers\client\CartController@deleteCartItem');
    Route::post('/change-user-password', 'src\controllers\client\UserController@changePassword');
} else {
    session_name('admin');
    session_start();
    Route::get('/admin/dashboard', 'src\controllers\admin\DashboardController@index');
    Route::get('/admin/users', 'src\controllers\admin\UserController@index');
    Route::get('/admin/categories', 'src\controllers\admin\CategoriesController@index');
    Route::get('/admin/brands', 'src\controllers\admin\BrandController@index');
    Route::get('/admin/vouchers', 'src\controllers\admin\VoucherController@index');
    Route::get('/admin/edit-user/{id}', 'src\controllers\admin\UserController@edit');
    Route::get('/admin/delete-user/{id}', 'src\controllers\admin\UserController@destroy');
    Route::get('/admin/edit-category/{id}','src\controllers\admin\CategoriesController@edit');
    Route::get('/admin/delete-category/{id}', 'src\controllers\admin\CategoriesController@destroy');
    Route::get('/admin/edit-brand/{id}', 'src\controllers\admin\BrandController@editBrand');
    Route::get('/admin/delete-brand/{id}', 'src\controllers\admin\BrandController@deleteBrand');
    Route::get('/admin/edit-voucher/{id}', 'src\controllers\admin\VoucherController@editVoucher');
    Route::get('/admin/delete-voucher/{id}','src\controllers\admin\VoucherController@deleteVoucher');
    Route::get('/admin/products', 'src\controllers\admin\ProductController@index');
    Route::get('/admin/products/new', 'src\controllers\admin\ProductController@create');
    Route::get('/admin/edit-product/{id}', 'src\controllers\admin\ProductController@edit');
    Route::get('/admin/delete-product/{id}', 'src\controllers\admin\ProductController@delete');
    Route::get('/admin/detail-product/{id}', 'src\controllers\admin\ProductController@show');


    Route::post('/admin/category-add', 'src\controllers\admin\CategoriesController@store');
    Route::post('/admin/category-edit', 'src\controllers\admin\CategoriesController@update');
    Route::post('/admin/add-brand', 'src\controllers\admin\BrandController@addBrand');
    Route::post('/admin/update-brand', 'src\controllers\admin\BrandController@updateBrand');
    Route::post('/admin/update-voucher', 'src\controllers\admin\VoucherController@editHandle');
    Route::post('/admin/add-voucher', 'src\controllers\admin\VoucherController@add');
    Route::post('/admin/update-product', 'src\controllers\admin\ProductController@update');
}

Route::dispatch($_SERVER['REQUEST_URI']);
// $url = isset($_GET['url']) ? $_GET['url'] : '';


// if (strpos($_SERVER['REQUEST_URI'], '/admin') === false) {
//     $pathViews = './src/views/client/';
//     session_name('client');
//     session_start();
//     $Category = new CategoryController;
//     $categoryData = $Category->getAllCategory();
//     if (isset($Category) && !empty($Category)) {
//         $GLOBALS['category'] = $categoryData;
//     }
//     switch ($url) {
//         case 'my-account':
//             include $pathViews . 'profile/my-account.php';
//             break;
//         case 'my-account-orders':
//             include $pathViews . 'profile/orders.php';
//             break;
//         case 'my-account-address':
//             $UserController = new UserController;
//             $UserController->showChangeAddressPage();
//             break;
//         case 'profile':
//             src\controllers\client\UserController::edit();
//             break;
//         case 'profile-update':
//             src\controllers\client\UserController::update();
//             break;
//         case 'my-account-change-password':
//             src\controllers\client\UserController::changePasswordform();
//             break;
//         case 'my-account-change-password-action':
//             src\controllers\client\UserController::changePassword();
//             break;

//         case 'product-detail-client':
//             $product = new ClientProductController();
//             $product->show();
//             break;
//         case 'cart':
//             CartController::index();
//             break;
//         case 'cart-add':
//             CartController::addToCart();
//             break;
//         case 'delete-all-cart':
//             CartController::deleteCart();
//             break;
//         case 'update-cart':
//             CartController::updateCartItem();
//             break;
//         case 'delete-cart-item':
//             CartController::deleteCartItem();
//             break;
//         case 'products':
            // $productList = new ClientProductController();
//             $productList->getProductByCategory();
//             break;
//         case 'register':
//             $RegisterModel = new RegisterController;
//             $RegisterModel->index();
//             break;
//         case 'register-submit':
//             $RegisterModel = new RegisterController;
//             $RegisterModel->register();
//             break;
//         case 'login':
//             $UserController = new LoginController;
//             $UserController->index();
//             break;
//         case 'login-submit':
//             $UserController = new LoginController;
//             $UserController->login();
//             break;
//         case 'logged-google':
//             $GoogleLoginController = new GoogleLoginController();
//             $GoogleLoginController->access();
//             break;
//         case 'google-login':
//             $GoogleLoginController = new GoogleLoginController();
//             $GoogleLoginController->login();
//             break;
//         case 'logout':
//             $LoginController = new LoginController();
//             $LoginController->logout();
//             break;

//         case 'home':
//             $HomeController = new HomeController();
//             $HomeController->index();
//             break;
//         case 'contact':
//             include $pathViews . '/contact/contact.php';
//             break;
//         case 'product2n':
//             include $pathViews . '/product2n/product2n.php';
//             break;
//         case 'forgot-password':
//             $ForgotPasswordController = new ForgotPasswordController;
//             $ForgotPasswordController->index();
//             break;
//         case 'reset-password':
//             $ForgotPasswordController = new ForgotPasswordController;
//             $ForgotPasswordController->sendMail();
//             break;
//         case 'new-password':
//             $ForgotPasswordController = new ForgotPasswordController;
//             $ForgotPasswordController->changePassword();
//             break;
//         case 'new-address':
//             $UserController = new UserController;
//             $UserController->changeAddress();
//             break;

//         case 'delete-address':
//             $UserController = new UserController;
//             $UserController->deleteUserAddress();
//             break;
//         case '404';
//             include $pathViews . '/404.php';
//             break;
//         case 'new-password-changed':
//             $ForgotPasswordController = new ForgotPasswordController;
//             $ForgotPasswordController->updatePassword();
//             break;
//         case 'changed-success':
//             include $pathViews . 'success.php';
//             break;
//         case 'search':
//             $search = new src\Controllers\Client\SearchController;
//             $search->search();
//             break;
//         case 'checkout':
//             CartController::checkout();
//             break;
//         case 'order':
//             OrderController::store();
//             break;
//         case 'order-list':
//             OrderController::index();
//             break;
//         default:
//             HomeController::index();
//             break;
//     }
// } else {
//     $pathViews = './src/views/admin/';
//     session_name('admin');
//     session_start();
//     switch ($url) {
//         case 'orders-list':
//             include $pathViews . 'pages/orders/orders.php';
//             break;
//         case 'vouchers-list':
//             $VoucherController = new VoucherController;
//             $VoucherController->index();
//             break;
//         case 'products':
//             $productList = new ProductController;
//             $productList->index();
//             break;
//         case 'product-add':
//             $product = new ProductController;
//             $product->create();
//             break;
//         case 'product-store':
//             $product = new ProductController;
//             $product->store();
//             break;

//         case 'products-detail':
//             $product = new ProductController;
//             $product->show();
//             break;
//         case 'products-edit':
//             $product = new ProductController;
//             $product->edit();
//             break;
//         case 'products-update':
//             $product = new ProductController;
//             $product->update();
//             break;
//         case 'products-delete':
//             $product = new ProductController;
//             $product->delete();
//             break;
//         case 'brands-list':
//             $BrandController = new BrandController;
//             $BrandController->index();
//             break;
//         case 'dashboard':
//             include $pathViews . 'index.php';
//             break;
//         case 'categories-list':
//             include $pathViews . 'pages/Categories/categories.php';
//             break;
//         case 'users':
//             AdminUserController::index();
//             break;
//         case 'users-store':
//             AdminUserController::store();
//             break;
//         case 'users-edit':
//             AdminUserController::edit();
//             break;
//         case 'users-update':
//             AdminUserController::update();
//             break;
//         case 'users-delete':
//             AdminUserController::destroy();

//             break;
//         case 'add-Brand':
//             $BrandController = new BrandController;
//             $BrandController->addBrand();
//             break;
//         case 'edit-Brand':
//             $BrandController = new BrandController;
//             $BrandController->editBrand();
//             break;
//         case 'update-Brand':

//             $BrandController = new BrandController;
//             $BrandController->updateBrand();
//             break;
//         case 'delete-Brand':
//             $BrandController = new BrandController;
//             $BrandController->deleteBrand();
//             break;
//         case 'add-voucher':
//             $VoucherController = new VoucherController;
//             $VoucherController->add();
//             break;
//         case 'delete-voucher':
//             $VoucherController = new VoucherController;
//             $VoucherController->deleteVoucher();
//             break;
//         case 'edit-voucher':
//             $VoucherController = new VoucherController();
//             $VoucherController->editVoucher();
//             break;
//         case 'edit-voucher-submit':
//             $VoucherController = new VoucherController();
//             $VoucherController->editHandle();
//             break;

//         case 'categories':
//             $CategoriesController = new CategoriesController();
//             $CategoriesController->index();
//             break;

//         case 'create-categories':
//             $CategoriesController = new CategoriesController();
//             $CategoriesController->create();
//             break;

//         case 'store-categories':
//             $CategoriesController = new CategoriesController();
//             $CategoriesController->store();
//             break;

//         case 'edit-categories':
//             $CategoriesController = new CategoriesController();
//             $CategoriesController->edit();
//             break;

//         case 'update-categories':
//             $CategoriesController = new CategoriesController();
//             $CategoriesController->update();
//             break;

//         case 'delete-categories':
//             $CategoriesController = new CategoriesController();
//             $CategoriesController->destroy();
//             break;
//         default:
//             include $pathViews . 'index.php';
//     }
// }
