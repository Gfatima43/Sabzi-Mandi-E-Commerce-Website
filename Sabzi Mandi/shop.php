<?php
session_start();
include 'include/db.php';

// Get all products
$products_query = "SELECT * FROM products WHERE status='0' ORDER BY id DESC";
$products_result = mysqli_query($conn, $products_query);

// Filter by category if set
if (isset($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $products_query = "SELECT * FROM products WHERE status='0' AND category='$category' ORDER BY id DESC";
    $products_result = mysqli_query($conn, $products_query);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Shop - Sabzi Mandi</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <?php include 'assets/header.php'; ?>

    <!-- Page Header -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Our Products</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white">Shop</li>
        </ol>
    </div>

    <!-- Products Section -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row g-4">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="card shadow-lg shop-filter-card">
                        <div class="card-header shop-filter-header">
                            <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Products</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3 shop-filter-title">Categories</h6>
                            <div class="list-group">
                                <a href="shop.php" class="list-group-item list-group-item-action shop-category-link">
                                    <i class="fas fa-list me-2"></i>All Products
                                </a>
                                <a href="shop.php?category=fruit" class="list-group-item list-group-item-action shop-category-link">
                                    <i class="fas fa-apple-alt me-2"></i>Fruits
                                </a>
                                <a href="shop.php?category=vegetable" class="list-group-item list-group-item-action shop-category-link">
                                    <i class="fas fa-carrot me-2"></i>Vegetables
                                </a>
                                <a href="shop.php?category=dry-goods" class="list-group-item list-group-item-action shop-category-link">
                                    <i class="fas fa-cube me-2"></i>Dry Goods
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                    <?php if (mysqli_num_rows($products_result) > 0): ?>
                        <div class="row g-4">
                            <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="product-item rounded overflow-hidden">
                                        <div class="position-relative overflow-hidden product-img">
                                            <img src="img/<?= htmlspecialchars($product['image']) ?>"
                                                class="img-fluid w-100"
                                                alt="<?= htmlspecialchars($product['name']) ?>"
                                                class="card-img-top product-image-container">
                                            <div class="bg-secondary rounded-circle position-absolute start-0 top-0 p-3 ms-3 mt-3 d-flex product-badge">
                                                <span class="product-badge-text">NEW</span>
                                            </div>
                                        </div>
                                        <div class="p-4 border border-secondary border-top-0">
                                            <h4 class="product-title"><?= htmlspecialchars($product['name']) ?></h4>
                                            <p class="text-dark fs-5 fw-bold product-price-text">
                                                Rs <?= number_format($product['price'], 2) ?>
                                            </p>
                                            <p class="text-body small text-truncate mb-3"><?= htmlspecialchars(substr($product['description'], 0, 60)) ?>...</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="<?= isset($_SESSION['auth']) ? 'cart.php?add=' . $product['id'] : 'login.php' ?>"
                                                    class="btn btn-sm add-to-cart-btn">
                                                    <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                                </a>
                                                <button class="btn btn-sm product-add-btn">
                                                    <i class="fas fa-heart"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center py-5">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <h4>No Products Found</h4>
                            <p>Sorry, no products match your filter. Please try another category.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'assets/footer.php'; ?>

    <!-- Back to Top -->
    <a href="#" class="btn border-3 rounded-circle back-to-top">
        <i class="fa fa-arrow-up"></i>
    </a>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Back to top button
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                $('.back-to-top').fadeIn();
            } else {
                $('.back-to-top').fadeOut();
            }
        });
        $('.back-to-top').click(function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 800);
        });
    </script>
</body>

</html>