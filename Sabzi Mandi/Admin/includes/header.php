<?php
// Check if user is logged in and is admin
if (!isset($_SESSION['auth']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sabzi Mandi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/material-icons/1.13.12/material-icons.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Admin Header Top -->
    <div class="admin-header-top fixed-top">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 admin-header-title">Admin Dashboard</h4>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-white">Welcome, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong></span>
                    <a href="../logout.php" class="btn btn-sm btn-light text-dark">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="sidebar-brand">
            <h3>Sabzi Mandi</h3>
        </div>
        <nav class="nav flex-column nav-pills mt-3">
            <a class="nav-link <?= ($_SERVER['SCRIPT_NAME'] == '/Sabzi%20Mandi/Admin/index.php' ? 'active' : '') ?>" href="index.php">
                <i class="fas fa-home me-2"></i>Dashboard
            </a>
            <a class="nav-link <?= (strpos($_SERVER['SCRIPT_NAME'], 'product') !== false ? 'active' : '') ?>" href="product.php">
                <i class="fas fa-list me-2"></i>Products
            </a>
            <a class="nav-link <?= ($_SERVER['SCRIPT_NAME'] == '/Sabzi%20Mandi/Admin/add-product.php' ? 'active' : '') ?>" href="add-product.php">
                <i class="fas fa-plus-circle me-2"></i>Add Product
            </a>
            <a class="nav-link" href="index.php">
                <i class="fas fa-chart-line me-2"></i>Reports
            </a>
            <a class="nav-link" href="index.php">
                <i class="fas fa-cog me-2"></i>Settings
            </a>
        </nav>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>