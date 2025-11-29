<?php
session_start();
include '../include/db.php';
include '../Authority/function.php';

if (!function_exists('redirect')) {
    /**
     * Redirect to a location and optionally store a flash message in session.
     *
     * @param string $location URL or path to redirect to
     * @param string|null $message Optional message to store in session under 'flash_message'
     */
    function redirect($location, $message = null) {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
        if ($message !== null) {
            $_SESSION['flash_message'] = $message;
        }
        header('Location: ' . $location);
        exit();
    }
}

// Add Product
if (isset($_POST['add_product'])) {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_category = mysqli_real_escape_string($conn, $_POST['product_category']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $status = isset($_POST['status']) ? $_POST['status'] : '0';

    // Image upload
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        $image_temp = $_FILES['image']['tmp_name'];
        $image_path = '../img/' . $image;
        
        // Create img directory if not exists
        if (!file_exists('../img')) {
            mkdir('../img', 0777, true);
        }
        
        move_uploaded_file($image_temp, $image_path);
    }

    $query = "INSERT INTO products (name, category, price, description, image, status) 
              VALUES ('$product_name', '$product_category', '$product_price', '$product_description', '$image', '$status')";

    if (mysqli_query($conn, $query)) {
        redirect('add-product.php?status=success', "Product added successfully");
    } else {
        redirect('add-product.php?status=error', "Something went wrong: " . mysqli_error($conn));
    }
}

// Update Product
elseif (isset($_POST['update_product'])) {
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_category = mysqli_real_escape_string($conn, $_POST['product_category']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $status = isset($_POST['status']) ? $_POST['status'] : '0';
    $old_image = mysqli_real_escape_string($conn, $_POST['old_image']);

    // Image handling
    $image = $old_image;
    if (!empty($_FILES['image']['name'])) {
        // Delete old image
        if (!empty($old_image) && file_exists('../img/' . $old_image)) {
            unlink('../img/' . $old_image);
        }

        // Upload new image
        $image = time() . '_' . $_FILES['image']['name'];
        $image_temp = $_FILES['image']['tmp_name'];
        $image_path = '../img/' . $image;
        move_uploaded_file($image_temp, $image_path);
    }

    $update_query = "UPDATE products SET 
                        name = '$product_name', 
                        category = '$product_category', 
                        price = '$product_price', 
                        description = '$product_description', 
                        image = '$image', 
                        status = '$status' 
                     WHERE id = '$product_id'";

    if (mysqli_query($conn, $update_query)) {
        redirect('edit-product.php?id=' . $product_id . '&status=success', "Product updated successfully");
    } else {
        redirect('edit-product.php?id=' . $product_id . '&status=error', "Something went wrong: " . mysqli_error($conn));
    }
}

// Delete Product
elseif (isset($_POST['delete_product'])) {
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);

    // Get product details
    $product_query = "SELECT * FROM products WHERE id = '$product_id'";
    $product_result = mysqli_query($conn, $product_query);

    if ($product_result && mysqli_num_rows($product_result) > 0) {
        $product = mysqli_fetch_assoc($product_result);
        
        // Delete image
        if (!empty($product['image']) && file_exists('../img/' . $product['image'])) {
            unlink('../img/' . $product['image']);
        }

        // Delete product from DB
        $delete_query = "DELETE FROM products WHERE id = '$product_id'";
        if (mysqli_query($conn, $delete_query)) {
            echo 200;
        } else {
            echo 500;
        }
    } else {
        echo 404;
    }
    exit();
}

// Invalid request
else {
    redirect('product.php', "Invalid request");
}
?>