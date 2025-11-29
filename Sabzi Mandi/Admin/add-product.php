<?php
session_start();
include '../include/db.php';
include '../middleware/adminMiddleware.php';
include 'includes/header.php';
?>

<div class="admin-content admin-index-content">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-lg">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2 text-warning"></i>Add New Product</h4>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($_GET['status'])): ?>
                        <?php if ($_GET['status'] == 'success'): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>Product added successfully!
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>Error adding product. Please try again.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form action="code.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="product_name" class="form-label"><strong>Product Name</strong></label>
                                    <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Enter product name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="product_category" class="form-label"><strong>Category</strong></label>
                                    <select class="form-select" id="product_category" name="product_category" required>
                                        <option value="" selected>Select Category</option>
                                        <option value="fruit">Fruit</option>
                                        <option value="vegetable">Vegetable</option>
                                        <option value="dry-goods">Dry Goods</option>
                                        <option value="herbs">Herbs & Spices</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="product_price" class="form-label"><strong>Price (Rs)</strong></label>
                                    <input type="number" class="form-control" id="product_price" name="product_price" placeholder="Enter price" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label"><strong>Status</strong></label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="status_visible" name="status" value="0" checked>
                                            <label class="form-check-label" for="status_visible">Visible</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="status_hidden" name="status" value="1">
                                            <label class="form-check-label" for="status_hidden">Hidden</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="product_description" class="form-label"><strong>Description</strong></label>
                            <textarea class="form-control" id="product_description" name="product_description" rows="4" placeholder="Enter product description" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label"><strong>Product Image</strong></label>
                            <input type="file" class="form-control p-3" id="image" name="image" accept="image/*" required>
                            <small class="text-muted">Accepted formats: JPG, PNG, GIF. Max size: 5MB</small>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="product.php" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg" name="add_product">
                                <i class="fas fa-save me-2"></i>Add Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>