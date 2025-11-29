<?php
session_start();
include 'include/db.php';

// Get all active products
$products_query = "SELECT * FROM products WHERE status='0' ORDER BY id DESC";
$products_result = mysqli_query($conn, $products_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Sabzi Mandi - Fresh Vegetables & Fruits</title>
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

    <!-- Hero Section -->
    <div class="container-fluid py-5 mb-5 hero-header hero-header-image">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-md-12 col-lg-7">
                    <h4 class="mb-3 text-secondary">100% Organic Foods</h4>
                    <h1 class="mb-5 display-3 text-primary">Fresh & Organic Vegetables</h1>
                    <div class="position-relative mx-auto">
                        <input class="form-control border-2 border-secondary w-75 py-3 px-4 rounded-pill" type="text" placeholder="Search products...">
                        <button type="submit" class="btn btn-primary border-2 border-secondary py-3 px-4 position-absolute rounded-pill text-white hero-search-btn">Search</button>
                    </div>
                </div>
                <div class="col-md-12 col-lg-5">
                    <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active rounded">
                                <img src="img/hero-img-1.png" class="img-fluid w-100 h-100 bg-secondary rounded" alt="First slide">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            <div class="tab-class text-center">
                <div class="row g-4">
                    <div class="col-lg-4 text-start">
                        <h1>Our Fresh Products</h1>
                    </div>
                    <div class="col-lg-8 text-end">
                        <ul class="nav nav-pills d-inline-flex text-center mb-5">
                            <li class="nav-item">
                                <a class="d-flex m-2 py-2 bg-light rounded-pill active" data-bs-toggle="pill" href="#tab-1">
                                    <span class="text-dark category-label">All Products</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="d-flex py-2 m-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-2">
                                    <span class="text-dark category-label">Vegetables</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="d-flex m-2 py-2 bg-light rounded-pill" data-bs-toggle="pill" href="#tab-3">
                                    <span class="text-dark category-label">Fruits</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="tab-content">
                    <div id="tab-1" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            <?php if (mysqli_num_rows($products_result) > 0): ?>
                                <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/<?= htmlspecialchars($product['image']) ?>"
                                                    class="img-fluid w-100 rounded-top product-img-home"
                                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                                    onerror="this.src='img/placeholder.jpg'">
                                            </div>
                                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" class="product-badge-home">
                                                <?= ucfirst($product['category']) ?>
                                            </div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4><?= htmlspecialchars($product['name']) ?></h4>
                                                <p><?= substr(htmlspecialchars($product['description']), 0, 60) ?>...</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="text-dark fs-5 fw-bold mb-0">Rs <?= number_format($product['price'], 2) ?>/kg</p>
                                                    <?php if (isset($_SESSION['auth'])): ?>
                                                        <a href="cart.php?add=<?= $product['id'] ?>"
                                                            class="btn border border-secondary rounded-pill px-3 text-primary">
                                                            <i class="fa fa-shopping-bag me-2 text-primary"></i>Add to cart
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="login.php"
                                                            class="btn border border-secondary rounded-pill px-3 text-primary">
                                                            <i class="fa fa-shopping-bag me-2 text-primary"></i>Login to Buy
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="alert alert-info text-center">
                                        <h4>No products available at the moment</h4>
                                        <p>Please check back later!</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div id="tab-2" class="tab-pane fade show p-0">
                        <div class="row g-4">
                            <?php
                            mysqli_data_seek($products_result, 0);
                            $has_vegetables = false;
                            while ($product = mysqli_fetch_assoc($products_result)):
                                if ($product['category'] == 'vegetable'):
                                    $has_vegetables = true;
                            ?>
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/<?= htmlspecialchars($product['image']) ?>"
                                                    class="img-fluid w-100 rounded-top"
                                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                                    class="product-img-home">
                                            </div>
                                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" class="product-badge-home">
                                                <?= ucfirst($product['category']) ?>
                                            </div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4><?= htmlspecialchars($product['name']) ?></h4>
                                                <p><?= substr(htmlspecialchars($product['description']), 0, 60) ?>...</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="text-dark fs-5 fw-bold mb-0">Rs <?= number_format($product['price'], 2) ?>/kg</p>
                                                    <?php if (isset($_SESSION['auth'])): ?>
                                                        <a href="cart.php?add=<?= $product['id'] ?>"
                                                            class="btn border border-secondary rounded-pill px-3 text-primary">
                                                            <i class="fa fa-shopping-bag me-2 text-primary"></i>Add to cart
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="login.php"
                                                            class="btn border border-secondary rounded-pill px-3 text-primary">
                                                            <i class="fa fa-shopping-bag me-2 text-primary"></i>Login to Buy
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                endif;
                            endwhile;
                            if (!$has_vegetables):
                                ?>
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No vegetables available</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div id="tab-3" class="tab-pane fade show p-0">
                        <div class="row g-4">
                            <?php
                            mysqli_data_seek($products_result, 0);
                            $has_fruits = false;
                            while ($product = mysqli_fetch_assoc($products_result)):
                                if ($product['category'] == 'fruit'):
                                    $has_fruits = true;
                            ?>
                                    <div class="col-md-6 col-lg-4 col-xl-3">
                                        <div class="rounded position-relative fruite-item">
                                            <div class="fruite-img">
                                                <img src="img/<?= htmlspecialchars($product['image']) ?>"
                                                    class="img-fluid w-100 rounded-top"
                                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                                    class="product-img-home">
                                            </div>
                                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" class="product-badge-home">
                                                <?= ucfirst($product['category']) ?>
                                            </div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4><?= htmlspecialchars($product['name']) ?></h4>
                                                <p><?= substr(htmlspecialchars($product['description']), 0, 60) ?>...</p>
                                                <div class="d-flex justify-content-between flex-lg-wrap">
                                                    <p class="text-dark fs-5 fw-bold mb-0">Rs <?= number_format($product['price'], 2) ?>/kg</p>
                                                    <?php if (isset($_SESSION['auth'])): ?>
                                                        <a href="cart.php?add=<?= $product['id'] ?>"
                                                            class="btn border border-secondary rounded-pill px-3 text-primary">
                                                            <i class="fa fa-shopping-bag me-2 text-primary"></i>Add to cart
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="login.php"
                                                            class="btn border border-secondary rounded-pill px-3 text-primary">
                                                            <i class="fa fa-shopping-bag me-2 text-primary"></i>Login to Buy
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                endif;
                            endwhile;
                            if (!$has_fruits):
                                ?>
                                <div class="col-12">
                                    <div class="alert alert-info text-center">No fruits available</div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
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