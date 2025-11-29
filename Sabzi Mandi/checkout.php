<?php
session_start();
include 'include/db.php';

// Check if the user is logged in
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.image 
               FROM cart c 
               JOIN products p ON c.product_id = p.id 
               WHERE c.user_id = '$user_id'";
$cart_result = mysqli_query($conn, $cart_query);

// Check if cart is empty
if (mysqli_num_rows($cart_result) == 0) {
    $_SESSION['error'] = "Your cart is empty!";
    header("Location: cart.php");
    exit();
}

$grand_total = 0;
$cart_items = [];

while ($item = mysqli_fetch_assoc($cart_result)) {
    $total = $item['price'] * $item['quantity'];
    $grand_total += $total;
    $cart_items[] = $item;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $postcode = mysqli_real_escape_string($conn, $_POST['code']);

    // Insert into orders table
    $total_with_shipping = $grand_total + 99;
    $query = "INSERT INTO orders (user_id, first_name, last_name, phone, address, town_city, country, postcode, total_amount)
              VALUES ('$user_id', '$fname', '$lname', '$phone', '$address', '$city', '$country', '$postcode', '$total_with_shipping')";

    if (mysqli_query($conn, $query)) {
        $order_id = mysqli_insert_id($conn);

        // Insert order items
        foreach ($cart_items as $item) {
            $pid = $item['product_id'];
            $qty = $item['quantity'];
            $price = $item['price'];
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price)
                                 VALUES ($order_id, $pid, $qty, $price)");
        }

        // Clear cart
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

        $_SESSION['success'] = "Order placed successfully!";
        header("Location: thankyou.php?order_id=$order_id");
        exit();
    } else {
        $_SESSION['error'] = "Order failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Checkout | Sabzi Mandi</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <?php include 'assets/header.php'; ?>

    <!-- Page Header -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Checkout</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="cart.php">Cart</a></li>
            <li class="breadcrumb-item active text-white">Checkout</li>
        </ol>
    </div>

    <!-- Checkout Page -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <h1 class="mb-4">Billing Details</h1>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row g-5">
                    <div class="col-md-12 col-lg-6 col-xl-7">
                        <div class="row">
                            <div class="col-md-12 col-lg-6">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">First Name<sup>*</sup></label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-6">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">Last Name<sup>*</sup></label>
                                    <input type="text" name="last_name" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">Address<sup>*</sup></label>
                            <input type="text" name="address" class="form-control" placeholder="House Number, Street Name" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">Town/City<sup>*</sup></label>
                            <input type="text" name="city" class="form-control" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">Country<sup>*</sup></label>
                            <input type="text" name="country" class="form-control" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">Postcode/Zip<sup>*</sup></label>
                            <input type="text" name="code" class="form-control" required>
                        </div>

                        <div class="form-item">
                            <label class="form-label my-3">Mobile<sup>*</sup></label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-12 col-lg-6 col-xl-5">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Product</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item):
                                        $total = $item['price'] * $item['quantity'];
                                    ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center mt-2">
                                                    <img src="img/<?= htmlspecialchars($item['image']) ?>"
                                                        class="img-fluid rounded-circle"
                                                        class="img-fluid rounded checkout-image"
                                                        alt="<?= htmlspecialchars($item['name']) ?>">
                                                </div>
                                            </td>
                                            <td class="py-4"><?= htmlspecialchars($item['name']) ?></td>
                                            <td class="py-4">Rs <?= number_format($item['price'], 2) ?></td>
                                            <td class="py-4"><?= $item['quantity'] ?></td>
                                            <td class="py-4">Rs <?= number_format($total, 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>

                                    <tr>
                                        <td colspan="3"></td>
                                        <td class="py-4">
                                            <p class="mb-0 text-dark">Subtotal</p>
                                        </td>
                                        <td class="py-4">
                                            <div class="border-bottom border-top py-2">
                                                <p class="mb-0 text-dark">Rs <?= number_format($grand_total, 2) ?></p>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="3"></td>
                                        <td class="py-4">
                                            <p class="mb-0 text-dark">Shipping</p>
                                        </td>
                                        <td class="py-4">
                                            <p class="mb-0">Rs 99.00</p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="3"></td>
                                        <td class="py-4">
                                            <p class="mb-0 text-dark text-uppercase">TOTAL</p>
                                        </td>
                                        <td class="py-4">
                                            <div class="border-bottom border-top py-2">
                                                <p class="mb-0 text-dark fw-bold">Rs <?= number_format($grand_total + 99, 2) ?></p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-3">
                            <div class="col-12">
                                <div class="form-check text-start my-3">
                                    <input type="radio" class="form-check-input bg-primary border-0"
                                        id="cod" name="payment_method" value="cod" checked>
                                    <label class="form-check-label" for="cod">Cash On Delivery</label>
                                </div>
                                <p class="text-start text-muted">Pay with cash upon delivery</p>
                            </div>
                        </div>

                        <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                            <button type="submit" class="btn border-secondary py-3 px-4 text-uppercase w-100 text-primary">
                                Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'assets/footer.php'; ?>

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top">
        <i class="fa fa-arrow-up"></i>
    </a>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>