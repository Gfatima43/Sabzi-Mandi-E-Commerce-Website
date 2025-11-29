<?php
session_start();
include 'include/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Contact Us - Sabzi Mandi</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <?php include 'assets/header.php'; ?>

    <!-- Page Header -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Contact Us</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white">Contact</li>
        </ol>
    </div>

    <!-- Contact Section -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row g-4">
                <!-- Contact Info -->
                <div class="col-lg-4">
                    <div class="card shadow-lg mb-4 contact-info-card contact-card-green">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3 contact-card-title contact-card-title-green"><i class="fas fa-map-marker-alt me-2"></i>Our Location</h5>
                            <p class="card-text contact-card-text">
                                Sabzi Mandi Office<br>
                                Islamabad, Pakistan<br>
                                zip code: 44000
                            </p>
                        </div>
                    </div>

                    <div class="card shadow-lg mb-4 contact-info-card contact-card-orange">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3 contact-card-title contact-card-title-orange"><i class="fas fa-phone me-2"></i>Phone Number</h5>
                            <p class="card-text contact-card-text">
                                <a href="tel:+923000000000" class="text-decoration-none contact-link">+92 300 0000000</a><br>
                                <a href="tel:+923111111111" class="text-decoration-none contact-link">+92 311 1111111</a>
                            </p>
                        </div>
                    </div>

                    <div class="card shadow-lg contact-info-card contact-card-dark">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3 contact-card-title contact-card-title-dark"><i class="fas fa-envelope me-2"></i>Email Address</h5>
                            <p class="card-text">
                                <a href="mailto:info@sabzimandi.com" class="text-decoration-none contact-link">info@sabzimandi.com</a><br>
                                <a href="mailto:support@sabzimandi.com" class="text-decoration-none contact-link">support@sabzimandi.com</a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="card shadow-lg contact-form-card">
                        <div class="card-header contact-form-header">
                            <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Send us a Message</h5>
                        </div>
                        <div class="card-body p-4">
                            <form>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label contact-form-label">Your Name</label>
                                        <input type="text" class="form-control" placeholder="Enter your name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label contact-form-label">Your Email</label>
                                        <input type="email" class="form-control" placeholder="Enter your email" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label contact-form-label">Subject</label>
                                    <input type="text" class="form-control" placeholder="Enter subject" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label contact-form-label">Message</label>
                                    <textarea class="form-control" rows="5" placeholder="Enter your message" required></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 contact-submit-btn">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="row g-4 mt-4">
                <div class="col-12">
                    <div class="card shadow-lg">
                        <div class="card-body p-0">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3318.9203896821606!2d74.34920731532578!3d33.68409597327049!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38dfbeb1234567890!2sIslamabad%2C%20Pakistan!5e0!3m2!1sen!2s!4v1234567890"
                                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'assets/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>