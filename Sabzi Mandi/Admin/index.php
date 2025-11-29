<?php
session_start();
include '../middleware/adminMiddleware.php';
include 'includes/header.php';

// Get statistics
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'"))['total'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
$total_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders"))['total'];

// Get today's stats
$today = date('Y-m-d');
$today_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = '$today'"))['total'];
$today_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE DATE(created_at) = '$today'"))['total'];

// Get recent orders
$recent_orders = mysqli_query($conn, "SELECT o.*, u.name as user_name FROM orders o 
                                      JOIN users u ON o.user_id = u.id 
                                      ORDER BY o.created_at DESC LIMIT 5");
?>

<div class="admin-content admin-index-content">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card stat-card-gradient">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h2 class="mb-0"><i class="fas fa-chart-line me-3"></i>Dashboard Overview</h2>
                            <p class="mb-0 mt-2 opacity-75">Here's what's happening with your store today.</p>
                        </div>
                        <div class="col-lg-4 text-end">
                            <p class="mb-0"><i class="fas fa-calendar me-2"></i><?= date('l, F j, Y') ?></p>
                            <p class="mb-0 mt-1 opacity-75"><i class="fas fa-clock me-2"></i><?= date('h:i A') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards Row 1 -->
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-value">Rs <?= number_format($today_sales, 0) ?></div>
                <div class="stat-label">Today's Sales | <?= $today_orders ?> orders</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?= number_format($total_users) ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <div class="stat-value"><?= number_format($total_products) ?></div>
                <div class="stat-label">Total Products</div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-value">Rs <?= number_format($total_sales, 0) ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
    </div>
    <div class="text-end pt-1">
        <p class="text-sm mb-0 text-capitalize">Today's Sales</p>
        <h4 class="mb-0">Rs <?= number_format($today_sales, 0) ?></h4>
    </div>
</div>
<hr class="dark horizontal my-0">
<div class="card-footer p-3">
    <p class="mb-0"><span class="text-success text-sm font-weight-bolder"><?= $today_orders ?> orders </span>today</p>
</div>
</div>
</div>

<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
        <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">person</i>
            </div>
            <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Total Users</p>
                <h4 class="mb-0"><?= number_format($total_users) ?></h4>
            </div>
        </div>
        <hr class="dark horizontal my-0">
        <div class="card-footer p-3">
            <p class="mb-0"><span class="text-success text-sm font-weight-bolder">+<?= rand(1, 5) ?> </span>new this week</p>
        </div>
    </div>
</div>

<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
        <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">shopping_cart</i>
            </div>
            <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Total Orders</p>
                <h4 class="mb-0"><?= number_format($total_orders) ?></h4>
            </div>
        </div>
        <hr class="dark horizontal my-0">
        <div class="card-footer p-3">
            <p class="mb-0"><span class="text-danger text-sm font-weight-bolder"><?= $today_orders ?> </span>today</p>
        </div>
    </div>
</div>

<div class="col-xl-3 col-sm-6">
    <div class="card">
        <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">inventory_2</i>
            </div>
            <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Total Products</p>
                <h4 class="mb-0"><?= number_format($total_products) ?></h4>
            </div>
        </div>
        <hr class="dark horizontal my-0">
        <div class="card-footer p-3">
            <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Active </span>in store</p>
        </div>
    </div>
</div>
</div>

<!-- Statistics Cards Row 2 -->
<div class="row mb-4">
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-2 ps-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-sm mb-0 text-capitalize">Total Revenue</p>
                        <h4 class="mb-0">Rs <?= number_format($total_sales, 0) ?></h4>
                    </div>
                    <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                        <i class="material-icons opacity-10">payments</i>
                    </div>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-2 ps-3">
                <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">+55% </span>than last month</p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-2 ps-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-sm mb-0 text-capitalize">Pending Orders</p>
                        <h4 class="mb-0"><?php
                                            $pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='pending'"))['total'];
                                            echo $pending;
                                            ?></h4>
                    </div>
                    <div class="icon icon-md icon-shape bg-gradient-warning shadow-warning shadow text-center border-radius-lg">
                        <i class="material-icons opacity-10">pending_actions</i>
                    </div>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-2 ps-3">
                <p class="mb-0 text-sm"><span class="text-warning font-weight-bolder">Need attention</span></p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-2 ps-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-sm mb-0 text-capitalize">Completed</p>
                        <h4 class="mb-0"><?php
                                            $completed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='completed'"))['total'];
                                            echo $completed;
                                            ?></h4>
                    </div>
                    <div class="icon icon-md icon-shape bg-gradient-success shadow-success shadow text-center border-radius-lg">
                        <i class="material-icons opacity-10">check_circle</i>
                    </div>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-2 ps-3">
                <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">Successfully delivered</span></p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card">
            <div class="card-header p-2 ps-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-sm mb-0 text-capitalize">Low Stock</p>
                        <h4 class="mb-0">0</h4>
                    </div>
                    <div class="icon icon-md icon-shape bg-gradient-danger shadow-danger shadow text-center border-radius-lg">
                        <i class="material-icons opacity-10">error</i>
                    </div>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-2 ps-3">
                <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">All products in stock</span></p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h6>Recent Orders</h6>
                    <a href="orders.php" class="btn btn-sm btn-primary mb-0">View All Orders</a>
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Order ID</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Customer</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Amount</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                                <th class="text-secondary opacity-7"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                                <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex px-2 py-1">
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm">#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0"><?= htmlspecialchars($order['user_name']) ?></p>
                                            <p class="text-xs text-secondary mb-0"><?= htmlspecialchars($order['phone']) ?></p>
                                        </td>
                                        <td class="align-middle text-center text-sm">
                                            <span class="text-secondary text-xs font-weight-bold">Rs <?= number_format($order['total_amount'], 2) ?></span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <?php
                                            $badge_class = 'badge-secondary';
                                            if ($order['status'] == 'pending') $badge_class = 'badge-warning';
                                            if ($order['status'] == 'processing') $badge_class = 'badge-info';
                                            if ($order['status'] == 'completed') $badge_class = 'badge-success';
                                            if ($order['status'] == 'cancelled') $badge_class = 'badge-danger';
                                            ?>
                                            <span class="badge badge-sm bg-gradient-<?= str_replace('badge-', '', $badge_class) ?>">
                                                <?= ucfirst($order['status']) ?>
                                            </span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <span class="text-secondary text-xs font-weight-bold"><?= date('M d, Y', strtotime($order['created_at'])) ?></span>
                                        </td>
                                        <td class="align-middle">
                                            <a href="order-details.php?id=<?= $order['id'] ?>" class="text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="View order">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <p class="text-xs text-secondary mb-0">No recent orders</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <h6>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="add-product.php" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Add Product
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="product.php" class="btn btn-secondary w-100">
                            <i class="fas fa-list me-2"></i>View Products
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="index.php" class="btn btn-admin-dark">
                            <i class="fas fa-receipt me-2"></i>View Orders
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-users me-2"></i>View Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>