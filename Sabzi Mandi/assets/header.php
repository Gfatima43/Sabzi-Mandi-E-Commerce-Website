<?php
// Get cart count
$cart_count = 0;
if (isset($_SESSION['auth']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $cart_count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id='$user_id'";
    $cart_count_result = mysqli_query($conn, $cart_count_query);
    if ($cart_count_result) {
        $cart_data = mysqli_fetch_assoc($cart_count_result);
        $cart_count = $cart_data['total'] ?? 0;
    }
}
?>

<!-- Navbar start -->
<div class="container-fluid fixed-top">
    <div class="container topbar bg-primary d-none d-lg-block">
        <div class="d-flex justify-content-between">
            <div class="top-info ps-2">
                <small class="me-3"><i class="fas fa-map-marker-alt me-2 topbar-icon"></i>
                    <a href="#" class="text-white">Karachi, Pakistan</a>
                </small>
                <small class="me-3"><i class="fas fa-envelope me-2 topbar-icon"></i>
                    <a href="#" class="text-white">info@sabzimandi.com</a>
                </small>
            </div>
            <div class="top-link pe-2">
                <?php if (isset($_SESSION['auth'])): ?>
                    <small class="text-white mx-2">
                        <i class="fas fa-user me-2"></i>Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
                    </small>
                    <a href="logout.php" class="text-white">
                        <small class="text-white ms-2">Logout</small>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="text-white">
                        <small class="text-white mx-2">Login</small>
                    </a>
                    <a href="register.php" class="text-white">
                        <small class="text-white mx-2">Register</small>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container px-0">
        <nav class="navbar navbar-light bg-white navbar-expand-xl">
            <a href="index.php" class="navbar-brand">
                <h1 class="text-primary display-6"><i class="fas fa-leaf me-2"></i>Sabzi Mandi</h1>
            </a>
            <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars text-primary"></span>
            </button>
            <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="shop.php" class="nav-item nav-link">Shop</a>
                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                    <?php if (isset($_SESSION['auth']) && $_SESSION['role'] == 'admin'): ?>
                        <a href="Admin/index.php" class="nav-item nav-link text-warning"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a>
                    <?php endif; ?>
                </div>
                <div class="d-flex m-3 me-0">
                    <button class="btn-search btn border btn-search-header" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="fas fa-search search-icon"></i>
                    </button>
                    <?php if (isset($_SESSION['auth'])): ?>
                        <a href="cart.php" class="position-relative me-4 my-auto">
                            <i class="fa fa-shopping-bag fa-2x header-icon"></i>
                            <?php if ($cart_count > 0): ?>
                                <span class="position-absolute rounded-circle d-flex align-items-center justify-content-center text-white px-1"
                                    class="position-absolute cart-badge">
                                    <?= $cart_count ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                    <a href="<?= isset($_SESSION['auth']) ? 'logout.php' : 'login.php' ?>" class="my-auto">
                        <i class="fas fa-user fa-2x header-icon"></i>
                    </a>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->

<!-- Modal Search Start -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content rounded-0">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex align-items-center">
                <div class="input-group w-75 mx-auto d-flex">
                    <input type="search" class="form-control p-3" placeholder="Search products..." aria-describedby="search-icon-1">
                    <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Search End -->