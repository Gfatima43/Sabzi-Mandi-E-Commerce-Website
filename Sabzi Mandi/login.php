<?php
session_start();
// Redirect if already logged in
if (isset($_SESSION['auth'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: Admin/index.php');
    } else {
        header('Location: index.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sabzi Mandi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <style>
        .login-page-body {
            background: linear-gradient(135deg, #81c408 0%, #6fa007 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-image-text {
            z-index: 1;
        }
    </style>
</head>

<body class="login-page-body">
    <div class="container">
        <div class="row login-container">
            <div class="col-md-6 d-none d-md-block p-0">
                <div class="login-image">
                    <div class="login-image-text text-center text-white">
                        <h1 class="display-4 fw-bold mb-3">Welcome Back!</h1>
                        <p class="lead">Login to access fresh vegetables and fruits</p>
                        <div class="mt-4">
                            <i class="fas fa-leaf fa-2x mb-3"></i>
                            <p class="fs-5">Fresh Organic Produce</p>
                            <i class="fas fa-truck fa-2x mb-3 d-block"></i>
                            <p class="fs-5">Fast Delivery</p>
                            <i class="fas fa-star fa-2x mb-3 d-block"></i>
                            <p class="fs-5">Best Quality</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 login-form">
                <h2 class="mb-4 text-center"><i class="fas fa-sign-in-alt me-2"></i>Login</h2>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'];
                                                                        unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'];
                                                                unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="Authority/auth.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label"><strong>Email Address</strong></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Password</strong></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a href="#" class="text-decoration-none text-primary">Forgot Password?</a>
                    </div>

                    <button type="submit" name="login" class="btn btn-login w-100 mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Account
                    </button>

                    <div class="text-center">
                        <p class="mb-0">Don't have an account? <a href="register.php" class="text-decoration-none fw-bold text-primary">Register Now</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>