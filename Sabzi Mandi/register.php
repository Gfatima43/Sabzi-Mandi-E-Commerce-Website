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
    <title>Register - Sabzi Mandi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <style>
        .register-page-body {
            background: linear-gradient(135deg, #81c408 0%, #6fa007 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }

        .register-image-text {
            z-index: 1;
        }
    </style>
</head>

<body class="register-page-body">
    <div class="container">
        <div class="row register-container">
            <div class="col-md-6 d-none d-md-block p-0">
                <div class="register-image">
                    <div class="register-image-text text-center text-white">
                        <h1 class="display-4 fw-bold mb-3">Join Sabzi Mandi!</h1>
                        <p class="lead">Get fresh produce delivered to your door</p>
                        <div class="mt-4">
                            <i class="fas fa-leaf fa-2x mb-3"></i>
                            <p class="fs-5">100% Organic Produce</p>
                            <i class="fas fa-truck fa-2x mb-3 d-block"></i>
                            <p class="fs-5">Fast Delivery</p>
                            <i class="fas fa-star fa-2x mb-3 d-block"></i>
                            <p class="fs-5">Best Quality & Prices</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 register-form">
                <h2 class="mb-4 text-center"><i class="fas fa-user-plus me-2"></i>Create Account</h2>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'];
                                                                        unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="Authority/auth.php" method="POST" id="registerForm">
                    <div class="mb-3">
                        <label class="form-label"><strong>Full Name</strong></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                        </div>
                    </div>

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
                            <input type="password" class="form-control" name="password" id="password" placeholder="Create password" required minlength="6">
                        </div>
                        <div class="password-strength mt-2 bg-secondary" id="strengthBar"></div>
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Confirm Password</strong></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" name="cpassword" id="cpassword" placeholder="Confirm password" required>
                        </div>
                        <small class="text-danger d-none" id="passwordError">Passwords do not match</small>
                    </div>

                    <input type="hidden" name="role" value="user">

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#">Terms & Conditions</a>
                        </label>
                    </div>

                    <button type="submit" name="register" class="btn btn-register w-100 mb-3">
                        <i class="fas fa-user-plus me-2"></i>Create Account
                    </button>

                    <div class="text-center">
                        <p class="mb-0">Already have an account? <a href="login.php" class="text-decoration-none fw-bold">Login Here</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strengthBar');
            let strength = 0;

            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            const colors = ['bg-danger', 'bg-warning', 'bg-info', 'bg-success', 'bg-success'];
            strengthBar.className = 'password-strength mt-2 ' + (colors[strength - 1] || 'bg-secondary');
            strengthBar.style.width = (strength * 20) + '%';
        });

        // Password match validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const cpassword = document.getElementById('cpassword').value;
            const error = document.getElementById('passwordError');

            if (password !== cpassword) {
                e.preventDefault();
                error.classList.remove('d-none');
                document.getElementById('cpassword').classList.add('is-invalid');
            } else {
                error.classList.add('d-none');
                document.getElementById('cpassword').classList.remove('is-invalid');
            }
        });
    </script>
</body>

</html>