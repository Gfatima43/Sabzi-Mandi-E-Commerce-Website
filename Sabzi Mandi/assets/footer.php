 <footer class="footer-main">
     <div class="container-fluid py-5">
         <div class="container py-5">
             <div class="row g-5">
                 <!-- About Section -->
                 <div class="col-lg-3 col-md-6">
                     <h5 class="mb-4 footer-section-title"><i class="fas fa-leaf me-2"></i>Sabzi Mandi</h5>
                     <p class="mb-0">Fresh organic vegetables and fruits delivered to your doorstep. Quality guaranteed, prices affordable.</p>
                     <div class="mt-4">
                         <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                         <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                         <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                         <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                     </div>
                 </div>

                 <!-- Quick Links -->
                 <div class="col-lg-3 col-md-6">
                     <h5 class="mb-4 footer-section-title"><i class="fas fa-link me-2"></i>Quick Links</h5>
                     <a href="index.php" class="d-block mb-2 text-white text-decoration-none">
                         <i class="fas fa-chevron-right me-2"></i>Home
                     </a>
                     <a href="shop.php" class="d-block mb-2 text-white text-decoration-none">
                         <i class="fas fa-chevron-right me-2"></i>Shop
                     </a>
                     <a href="contact.php" class="d-block mb-2 text-white text-decoration-none">
                         <i class="fas fa-chevron-right me-2"></i>Contact
                     </a>
                     <a href="#" class="d-block mb-2 text-white text-decoration-none">
                         <i class="fas fa-chevron-right me-2"></i>FAQ
                     </a>
                 </div>

                 <!-- Categories -->
                 <div class="col-lg-3 col-md-6">
                     <h5 class="mb-4 footer-section-title"><i class="fas fa-th me-2"></i>Categories</h5>
                     <a href="shop.php?category=fruit" class="d-block mb-2 text-white text-decoration-none">
                         <i class="fas fa-apple-alt me-2"></i>Fresh Fruits
                     </a>
                     <a href="shop.php?category=vegetable" class="d-block mb-2 text-white text-decoration-none">
                         <i class="fas fa-carrot me-2"></i>Fresh Vegetables
                     </a>
                     <a href="shop.php?category=dry-goods" class="d-block mb-2 text-white text-decoration-none">
                         <i class="fas fa-cube me-2"></i>Dry Goods
                     </a>
                     <a href="shop.php?category=herbs" class="d-block mb-2 text-white text-decoration-none">
                         <i class="fas fa-leaf me-2"></i>Herbs & Spices
                     </a>
                 </div>

                 <!-- Contact Info -->
                 <div class="col-lg-3 col-md-6">
                     <h5 class="mb-4 footer-section-title"><i class="fas fa-phone me-2"></i>Contact Info</h5>
                     <p class="mb-2">
                         <i class="fas fa-map-marker-alt me-2 footer-icon"></i>
                         Islamabad, Pakistan
                     </p>
                     <p class="mb-2">
                         <i class="fas fa-phone me-2 footer-icon"></i>
                         <a href="tel:+923000000000" class="text-white text-decoration-none">+92 300 0000000</a>
                     </p>
                     <p class="mb-2">
                         <i class="fas fa-envelope me-2 footer-icon"></i>
                         <a href="mailto:info@sabzimandi.com" class="text-white text-decoration-none">info@sabzimandi.com</a>
                     </p>
                 </div>
             </div>
         </div>
     </div>

     <!-- Footer Bottom -->
     <div class="footer-divider-line">
         <div class="container">
             <div class="row">
                 <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                     <span class="text-white">
                         &copy; <span id="year"></span> <strong class="footer-brand">Sabzi Mandi</strong>. All rights reserved.
                     </span>
                 </div>
                 <div class="col-md-6 text-center text-md-end">
                     <a href="#" class="text-white text-decoration-none me-3">Privacy Policy</a>
                     <a href="#" class="text-white text-decoration-none me-3">Terms & Conditions</a>
                     <a href="#" class="text-white text-decoration-none">Refund Policy</a>
                 </div>
             </div>
         </div>
     </div>
 </footer>
 <!-- Footer End -->

 <script>
     // Set current year
     document.getElementById('year').textContent = new Date().getFullYear();
 </script>

 <!--   JS Files   -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="assets/js/bootstrap.bundle.min.js"></script>
 <script src="assets/js/perfect-scrollbar.min.js"></script>
 <script src="assets/js/smooth-scrollbar.min.js"></script>
 <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
 <script src="assets/js/custom.js"></script>

 <!-- Alertify JS -->
 <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.0/build/alertify.min.js"></script>
 <script>
     <?php if ($_GET['status'] == 'success'): ?>
         alertify.set('notifier', 'position', 'top-right');
         alertify.success('Product added successfully!');
     <?php elseif ($_GET['status'] == 'error'): ?>
         alertify.set('notifier', 'position', 'top-right');
         alertify.error('Product adding failed. Please try again.');
     <?php endif; ?>
 </script>
 </body>

 </html>