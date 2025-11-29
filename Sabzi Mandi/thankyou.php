<?php
session_start();
include 'include/db.php';

// Check if user is logged in
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit();
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$user_id = $_SESSION['user_id'];

// Get order details
$order_query = "SELECT * FROM orders WHERE id='$order_id' AND user_id='$user_id'";
$order_result = mysqli_query($conn, $order_query);

if (mysqli_num_rows($order_result) == 0) {
    header("Location: index.php");
    exit();
}

$order = mysqli_fetch_assoc($order_result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Thank You | Sabzi Mandi</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <?php include 'assets/header.php'; ?>

    <!-- Thank You Section -->
    <div class="thank-you-container">
        <div class="thank-you-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>

            <h1>Thank You for Your Order!</h1>
            <p>Your order has been successfully placed and will be delivered soon.</p>

            <div class="order-details">
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-hashtag me-2"></i>Order ID:</span>
                    <span class="detail-value">#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-calendar me-2"></i>Order Date:</span>
                    <span class="detail-value"><?= date('F j, Y', strtotime($order['created_at'])) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-user me-2"></i>Recipient:</span>
                    <span class="detail-value"><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-phone me-2"></i>Phone:</span>
                    <span class="detail-value"><?= htmlspecialchars($order['phone']) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><i class="fas fa-map-marker-alt me-2"></i>Address:</span>
                    <span class="detail-value"><?= htmlspecialchars($order['address'] . ', ' . $order['town_city']) ?></span>
                </div>
                <div class="detail-row thank-you-detail-row">
                    <span class="detail-label"><i class="fas fa-money-bill-wave me-2"></i>Total Amount:</span>
                    <span class="detail-value thank-you-amount">Rs <?= number_format($order['total_amount'], 2) ?></span>
                </div>
            </div>

            <div class="thank-you-confirmation">
                <i class="fas fa-check-circle thank-you-confirmation-icon"></i>
                <strong class="thank-you-confirmation-title">Confirmation email sent!</strong>
                <p class="thank-you-confirmation-text">Check your email for order confirmation and tracking details.</p>
            </div>

            <div class="action-buttons">
                <a href="index.php" class="btn-home">
                    <i class="fas fa-home me-2"></i>Back to Home
                </a>
                <a href="shop.php" class="btn-shop">
                    <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'assets/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>