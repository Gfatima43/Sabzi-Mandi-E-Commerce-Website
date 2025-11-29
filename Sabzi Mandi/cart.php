<?php
session_start();
include 'include/db.php';

// Check if user is logged in
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Add to cart
if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];

    // Check if already in cart
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");

    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)");
    }

    header("Location: cart.php");
    exit();
}

// Remove from cart
if (isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id='$cart_id' AND user_id='$user_id'");
    header("Location: cart.php");
    exit();
}

// Update quantity
if (isset($_GET['update']) && isset($_GET['quantity'])) {
    $cart_id = (int)$_GET['update'];
    $quantity = (int)$_GET['quantity'];

    if ($quantity <= 0) {
        mysqli_query($conn, "DELETE FROM cart WHERE id='$cart_id' AND user_id='$user_id'");
    } else {
        mysqli_query($conn, "UPDATE cart SET quantity='$quantity' WHERE id='$cart_id' AND user_id='$user_id'");
    }

    header("Location: cart.php");
    exit();
}

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.image 
               FROM cart c 
               JOIN products p ON c.product_id = p.id 
               WHERE c.user_id = '$user_id'";
$cart_result = mysqli_query($conn, $cart_query);

$grand_total = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Cart | Sabzi Mandi</title>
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
        <h1 class="text-center text-white display-6">Shopping Cart</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white">Cart</li>
        </ol>
    </div>

    <!-- Cart Page -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="display-6 mb-0">Your Cart</h1>
                <a href="index.php" class="btn btn-primary rounded-pill px-4 py-3 text-uppercase">Continue Shopping</a>
            </div>

            <?php if (mysqli_num_rows($cart_result) == 0): ?>
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                    <h4>Your cart is empty</h4>
                    <p>Start adding products to your cart!</p>
                    <a href="index.php" class="btn btn-primary">Shop Now</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Product</th>
                                <th scope="col">Name</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($cart_result)):
                                $total = $item['price'] * $item['quantity'];
                                $grand_total += $total;
                            ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="img/<?= htmlspecialchars($item['image']) ?>"
                                                class="img-fluid me-3 rounded-circle cart-image"
                                                alt="<?= htmlspecialchars($item['name']) ?>">
                                        </div>
                                    </td>
                                    <td>
                                        <p class="mb-0 mt-4"><?= htmlspecialchars($item['name']) ?></p>
                                    </td>
                                    <td>
                                        <p class="mb-0 mt-4">Rs <?= number_format($item['price'], 2) ?></p>
                                    </td>
                                    <td>
                                        <div class="input-group quantity mt-4 quantity-input">
                                            <div class="input-group-btn">
                                                <a href="cart.php?update=<?= $item['id'] ?>&quantity=<?= $item['quantity'] - 1 ?>"
                                                    class="btn btn-sm btn-minus rounded-circle bg-light border">
                                                    <i class="fa fa-minus"></i>
                                                </a>
                                            </div>
                                            <input type="text" class="form-control form-control-sm text-center border-0"
                                                value="<?= $item['quantity'] ?>" readonly>
                                            <div class="input-group-btn">
                                                <a href="cart.php?update=<?= $item['id'] ?>&quantity=<?= $item['quantity'] + 1 ?>"
                                                    class="btn btn-sm btn-plus rounded-circle bg-light border">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="mb-0 mt-4">Rs <?= number_format($total, 2) ?></p>
                                    </td>
                                    <td>
                                        <a href="cart.php?remove=<?= $item['id'] ?>"
                                            class="btn btn-md rounded-circle bg-light border mt-4"
                                            onclick="return confirm('Remove this item from cart?')">
                                            <i class="fa fa-times text-danger"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row g-4 justify-content-end mt-4">
                    <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                        <div class="rounded p-4 cart-total-container">
                            <h1 class="display-6 mb-4 cart-total-header"><i class="fas fa-calculator me-2"></i>Cart Total</h1>
                            <div class="d-flex justify-content-between mb-4 pb-3 cart-total-row">
                                <h5 class="mb-0 me-4 cart-total-label">Subtotal:</h5>
                                <p class="mb-0 cart-subtotal-value">Rs <?= number_format($grand_total, 2) ?></p>
                            </div>
                            <div class="d-flex justify-content-between mb-4 pb-3 cart-total-row">
                                <h5 class="mb-0 me-4 cart-total-label">Shipping:</h5>
                                <p class="mb-0 cart-shipping-value">Rs 99.00</p>
                            </div>
                            <div class="py-3 mb-4 d-flex justify-content-between cart-final-total">
                                <h5 class="mb-0 ps-4 me-4 cart-final-label">Total:</h5>
                                <p class="mb-0 pe-4 cart-final-value">Rs <?= number_format($grand_total + 99, 2) ?></p>
                            </div>
                            <a href="checkout.php" class="btn btn-primary w-100 rounded-pill px-4 py-3 text-white mb-3 cart-checkout-btn">
                                <i class="fas fa-arrow-right me-2"></i>Proceed to Checkout
                            </a>
                            <a href="index.php" class="btn btn-outline-primary w-100 rounded-pill px-4 py-3 cart-continue-btn">
                                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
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