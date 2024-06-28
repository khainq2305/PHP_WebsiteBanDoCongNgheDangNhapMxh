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
    Route::get('/my-account/orders-list', 'src\controllers\client\OrderController@index');
    Route::get('/products/{id}', 'src\controllers\client\ProductController@getProductByCategory');
    Route::get('/my-account/delete-address', 'src\controllers\client\UserController@deleteUserAddress');
    Route::get('/checkout', 'src\controllers\client\CartController@checkout');
    Route::get('/login-google', 'src\controllers\client\GoogleLoginController@login');
    Route::get('/new-password', 'src\controllers\client\ForgotPasswordController@changePassword');
    Route::get('/change-success', 'src\controllers\client\HomeController@showSuccess');
    Route::get('/product-detail/{id}', 'src\controllers\client\ProductController@show');
    Route::get('/logged-google', 'src\controllers\client\GoogleLoginController@access');
    Route::get('/brand/{id}', 'src\controllers\client\ProductController@getProductByBrand');

    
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
    Route::get('/admin/edit-category/{id}', 'src\controllers\admin\CategoriesController@edit');
    Route::get('/admin/delete-category/{id}', 'src\controllers\admin\CategoriesController@destroy');
    Route::get('/admin/edit-brand/{id}', 'src\controllers\admin\BrandController@editBrand');
    Route::get('/admin/delete-brand/{id}', 'src\controllers\admin\BrandController@deleteBrand');
    Route::get('/admin/edit-voucher/{id}', 'src\controllers\admin\VoucherController@editVoucher');
    Route::get('/admin/delete-voucher/{id}', 'src\controllers\admin\VoucherController@deleteVoucher');
    Route::get('/admin/products', 'src\controllers\admin\ProductController@index');
    Route::get('/admin/products/new', 'src\controllers\admin\ProductController@create');
    Route::get('/admin/edit-product/{id}', 'src\controllers\admin\ProductController@edit');
    Route::get('/admin/delete-product/{id}', 'src\controllers\admin\ProductController@delete');
    Route::get('/admin/detail-product/{id}', 'src\controllers\admin\ProductController@show');
    Route::get('/admin/orders', 'src\controllers\admin\OrderController@index');
    Route::get('/admin/order-detail/{id}', 'src\controllers\admin\OrderController@show');
    Route::get('/admin/delete-order/{id}', 'src\controllers\admin\OrderController@destroy');
    Route::get('/admin/edit-order/{id}', 'src\controllers\admin\OrderController@edit');

    Route::post('/admin/add-product','src\controllers\admin\ProductController@store');
    Route::post('/admin/update-order','src\controllers\admin\OrderController@update');
    Route::post('/admin/category-add', 'src\controllers\admin\CategoriesController@store');
    Route::post('/admin/category-edit', 'src\controllers\admin\CategoriesController@update');
    Route::post('/admin/add-brand', 'src\controllers\admin\BrandController@addBrand');
    Route::post('/admin/update-brand', 'src\controllers\admin\BrandController@updateBrand');
    Route::post('/admin/update-voucher', 'src\controllers\admin\VoucherController@editHandle');
    Route::post('/admin/add-voucher', 'src\controllers\admin\VoucherController@add');
    Route::post('/admin/update-product', 'src\controllers\admin\ProductController@update');
}
Route::dispatch($_SERVER['REQUEST_URI']);