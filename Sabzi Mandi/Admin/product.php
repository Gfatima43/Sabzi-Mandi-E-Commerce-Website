<?php 
include '../middleware/adminMiddleware.php';
include 'includes/header.php'; 
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Products</h4>
                </div>
                <div class="card-body" id="product_table">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $products = getAll('products');
                            if (mysqli_num_rows($products) > 0) {
                                foreach ($products as $item) {
                                    echo "<tr>
                                    <td>" . $item['id'] . "</td>
                                    <td><img src='../img/" . $item['image'] . "' alt='" . $item['name'] . "' width='50'></td>
                                    <td>" . $item['name'] . "</td>
                                    <td>" . $item['price'] . "</td>
                                    <td>" . $item['category'] . "</td>
                                    <td>" . $item['description'] . "</td>
                                    <td>" . ($item['status'] == '0' ? 'Visible' : 'Hidden') . "</td>
                                    <td>
                                        <a href='edit-product.php?id=" . $item['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                        <button type='button' name='delete_product' class='btn btn-danger btn-sm delete_product' value='" . $item['id'] . "'>Delete</button>
                                    </td>
                                </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No products available</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table><a href="add-product.php" class="btn btn-primary" name="add_product" method="POST">Add Product</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/custom.js"></script>

<?php include 'includes/footer.php'; ?>