<?php

namespace src\controllers\Admin;

use src\models\Admin\Product;

class ProductController
{
    public function index()
    {
        $status = 1;
        $product = new Product();
        $results = $product->getAllProduct($status);
        $brands = $product->getAllBrands();
        $categories = $product->getAllCategories();
        if ($results->num_rows > 0) {
            $data = $results->fetch_all(MYSQLI_ASSOC);
            include 'src/views/admin/pages/products/products-list.php';
        } else {
            include 'src/views/admin/pages/products/products-list.php';
        }
    }

    // hiển thị giao diện form thêm
    public function create()
    {
        include 'src/views/admin/pages/products/product-add.php';
    }
    // xử lý form thêm

    public function store()
    {
        if (isset($_POST['submit'])) {
            $errors = [
                'name' => '',
                'price' => '',
                'description' => '',
                'thumbnail' => '',
                'image' => '',
                'quantity' => '',
                'weight' => '',
                'height' => '',
                'width' => '',
                'brand_id' => '',
                'category_id' => '',
            ];
    
            if (empty($_POST['name'])) {
                $errors['name'] = "Tên không được để trống.";
            }
            if (empty($_POST['price'])) {
                $errors['price'] = "Giá không được để trống.";
            }
            if (empty($_POST['description'])) {
                $errors['description'] = "Mô tả không được để trống.";
            }
            if (empty($_FILES['image']['name'])) {
                $errors['image'] = "Hình ảnh không được để trống.";
            }
            if (empty($_FILES['thumbnail']['name'][0])) {
                $errors['thumbnail'] = "Thumbnail không được để trống.";
            }
            if (empty($_POST['quantity'])) {
                $errors['quantity'] = "Số lượng không được để trống.";
            }
            if (empty($_POST['weight'])) {
                $errors['weight'] = "Trọng lượng không được để trống.";
            }
            if (empty($_POST['height'])) {
                $errors['height'] = "Chiều cao không được để trống.";
            }
            if (empty($_POST['width'])) {
                $errors['width'] = "Chiều rộng không được để trống.";
            }
            if (empty($_POST['brand_id'])) {
                $errors['brand_id'] = "Thương hiệu không được để trống.";
            }
            if (empty($_POST['category_id'])) {
                $errors['category_id'] = "Loại sản phẩm không được để trống.";
            }
            $hasErrors = false;
            foreach ($errors as $field => $error) {
                if (!empty($error)) {
                    $hasErrors = true;
                    break;
                }
            }
    
            if ($hasErrors) {
                $_SESSION['errors'] = $errors;
                $product = new Product();
                $results = $product->getAllProduct(1);
                $data = $results->fetch_all(MYSQLI_ASSOC);
                include 'src/views/admin/pages/products/product-add.php';
                return;
            }
            $name = $_POST['name'];
    
            $product = new Product();
            $existingProduct = $product->getProductByName($name);
    
            if ($existingProduct) {
                $_SESSION['error'] = "Sản phẩm đã tồn tại";
                header('Location: /admin?url=products');
                exit();
            }
            $target_dir = "public/uploads/";
            $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
            if (!in_array($imageFileType, $allowedTypes)) {
                $_SESSION['error'] = "Chỉ cho phép tải lên các tệp hình ảnh (JPG, JPEG, PNG, GIF)";
                header('Location: /admin?url=product-add');
                exit();
            }
    
            $checkImage = getimagesize($_FILES["image"]["tmp_name"]);
            if ($checkImage !== false) {
                $unique_image_name = uniqid() . '.' . $imageFileType;
                $target_image_file = $target_dir . $unique_image_name;
    
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_image_file)) {
                    $thumbnail_names = [];
                    foreach ($_FILES['thumbnail']['tmp_name'] as $key => $tmp_name) {
                        $thumbnailFileType = strtolower(pathinfo($_FILES["thumbnail"]["name"][$key], PATHINFO_EXTENSION));
                        if (in_array($thumbnailFileType, $allowedTypes)) {
                            $checkThumb = getimagesize($tmp_name);
                            if ($checkThumb !== false) {
                                $unique_thumbnail_name = uniqid() . '.' . $thumbnailFileType;
                                $target_thumbnail_file = $target_dir . $unique_thumbnail_name;
    
                                if (move_uploaded_file($tmp_name, $target_thumbnail_file)) {
                                    $thumbnail_names[] = $unique_thumbnail_name;
                                } else {
                                    $_SESSION['error'] = "Sorry, there was an error uploading your thumbnail.";
                                    header('Location: /admin?url=products');
                                    exit();
                                }
                            } else {
                                $_SESSION['error'] = "File is not an image.";
                                header('Location: /admin?url=products');
                                exit();
                            }
                        } else {
                            $_SESSION['error'] = "Chỉ cho phép tải lên các tệp hình ảnh (JPG, JPEG, PNG, GIF)";
                            header('Location: /admin?url=products');
                            exit();
                        }
                    }
    
                    $sale['price'] = (float)$_POST['price'];
                    $sale['discountRate'] = (float)$_POST['discountRate'];
    
                    $reducedPrice = ($sale['price'] * $sale['discountRate']) / 100;
                    $priceAfterSale = $sale['price'] - $reducedPrice;
    
                    $data = [
                        'name' => $name,
                        'price' => $_POST['price'],
                        'description' => $_POST['description'],
                        'thumbnail' => json_encode($thumbnail_names),
                        'image' => $unique_image_name,
                        'quantity' => $_POST['quantity'],
                        'reducedPrice' => $reducedPrice,
                        'priceAfterSale' => $priceAfterSale,
                        'discountRate' => $_POST['discountRate'],
                        'weight' => $_POST['weight'],
                        'height' => $_POST['height'],
                        'width' => $_POST['width'],
                        'brand_id' => $_POST['brand_id'],
                        'category_id' => $_POST['category_id'],
                        'status' => isset($_POST['status']) ? 1 : 2,
                    ];
    
                    $results = $product->createProduct($data);
    
                    if ($results) {
                        $_SESSION['success'] = "Thêm sản phẩm thành công";
                    } else {
                        $_SESSION['error'] = "Thêm sản phẩm thất bại";
                    }
                    header('Location: /admin?url=products-list');
                } else {
                    $_SESSION['error'] = "Sorry, there was an error uploading your file.";
                    header('Location:  /admin?url=product-add');
                }
            } else {
                $_SESSION['error'] = "File is not an image.";
                header('Location: /admin?url=product-add');
            }
        }
    }
    
    // hiển thị chi tiết
    public function show()
    {
        if (isset($_GET['id']) && $_GET['id']) {
            $id = $_GET['id'];
            $product = new Product();
            $result = $product->getOneProduct($id);
            include 'src/views/admin/pages/products/products-detail.php';
        } else {
            include 'src/views/admin/pages/products/products-detail.php';
        }
    }

    // hiển thị giao diện form chỉnh sửa

    public function edit()
    {
        if (isset($_GET['id']) && $_GET['id']) {
            $id = $_GET['id'];
            $product = new Product();
            $result = $product->getOneProduct($id);
            include 'src/views/admin/pages/products/products-edit.php';
        } else {
            echo 'Invalid product ID';
        }
    }
    // xử lý form chỉnh sửa (cập nhật)

    public function update()
    {
        if (isset($_POST['submit'])) {
            $name = $_POST['name'];
            $id = intval($_POST['id']);
    
            $product = new Product();
            $existingProduct = $product->getProductByName($name);
    
            // Check if the product name exists and it's not the current product being edited
            if ($existingProduct && $existingProduct['id'] != $id) {
                $_SESSION['error'] = "Sản phẩm đã tồn tại";
                header('Location: /admin?url=products-edit&id=' . $id);
                exit();
            }
    
            $target_dir = "public/uploads/";
            $data = [
                'name' => $name,
                'price' => $_POST['price'],
                'description' => $_POST['description'],
                'quantity' => $_POST['quantity'],
                'discountPrice' => $_POST['discountPrice'],
                'discountRate' => $_POST['discountRate'],
                'weight' => $_POST['weight'],
                'height' => $_POST['height'],
                'width' => $_POST['width'],
                'status' => isset($_POST['status']) ? 1 : 2,
            ];
    
            // Check if image file is uploaded
            if (!empty($_FILES["image"]["name"])) {
                $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    
                if (!in_array($imageFileType, $allowedTypes)) {
                    $_SESSION['error'] = "Chỉ cho phép tải lên các tệp hình ảnh (JPG, JPEG, PNG, GIF)";
                    header('Location: /admin?url=products-edit&id=' . $id);
                    exit();
                }
    
                $checkImage = getimagesize($_FILES["image"]["tmp_name"]);
                if ($checkImage !== false) {
                    $unique_image_name = uniqid() . '.' . $imageFileType;
                    $target_image_file = $target_dir . $unique_image_name;
    
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_image_file)) {
                        $data['image'] = $unique_image_name;
                    } else {
                        $_SESSION['error'] = "Đã có lỗi xảy ra khi tải lên hình ảnh.";
                        header('Location: /admin?url=products-edit&id=' . $id);
                        exit();
                    }
                } else {
                    $_SESSION['error'] = "Tệp không phải là hình ảnh.";
                    header('Location: /admin?url=products-edit&id=' . $id);
                    exit();
                }
            }
    
            // Check if thumbnail file is uploaded
            if (!empty($_FILES["thumbnail"]["name"])) {
                $thumbnailFileType = strtolower(pathinfo($_FILES["thumbnail"]["name"], PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    
                if (!in_array($thumbnailFileType, $allowedTypes)) {
                    $_SESSION['error'] = "Chỉ cho phép tải lên các tệp hình ảnh (JPG, JPEG, PNG, GIF)";
                    header('Location: /admin?url=products-edit&id=' . $id);
                    exit();
                }
    
                $checkThumb = getimagesize($_FILES["thumbnail"]["tmp_name"]);
                if ($checkThumb !== false) {
                    $unique_thumbnail_name = uniqid() . '.' . $thumbnailFileType;
                    $target_thumbnail_file = $target_dir . $unique_thumbnail_name;
    
                    if (move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_thumbnail_file)) {
                        $data['thumbnail'] = $unique_thumbnail_name;
                    } else {
                        $_SESSION['error'] = "Đã có lỗi xảy ra khi tải lên hình thu nhỏ.";
                        header('Location: /admin?url=products-edit&id=' . $id);
                        exit();
                    }
                } else {
                    $_SESSION['error'] = "Tệp không phải là hình ảnh.";
                    header('Location: /admin?url=products-edit&id=' . $id);
                    exit();
                }
            }
    
            $result = $product->updateProduct($id, $data);
    
            if ($result) {
                $_SESSION['success'] = "Cập nhật sản phẩm thành công";
            } else {
                $_SESSION['error'] = "Cập nhật sản phẩm không thành công";
            }
    
            header('Location: /admin?url=products');
            exit();
        } else {
            $_SESSION['error'] = "Vui lòng gửi biểu mẫu.";
            header('Location: /admin?url=products');
            exit();
        }
    }
    

    // thực hiện xoá

    public function delete()
    {
        if (isset($_GET['id']) && $_GET['id']) {
            $id = $_GET['id'];
            $product = new Product();
            $result = $product->deleteProduct($id);
            if ($result) {
                $_SESSION['success'] = "Xóa thành công";
                header('Location: /admin?url=products');
            } else {
                $_SESSION['error'] = "Xóa thất bại";
            }
            header('Location: /admin?url=products');
        } else {
            echo 'Không có id này!';
        }
    }
}
