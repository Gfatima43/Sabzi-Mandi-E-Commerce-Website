<?php 
include '../include/db.php';
include '../middleware/adminMiddleware.php';
include 'includes/header.php'; 

?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <?php
            if (isset($_GET['id'])) {
                $product_id = $_GET['id'];
                $products = getByID('products', $product_id);
                
                if (mysqli_num_rows($products) > 0) {
                    $data = mysqli_fetch_array($products);
                ?>
                <div class="card">
                <div class="card-header">
                    <h4 class="text-center">Edit Product
                        <a href="product.php" class="btn btn-primary float-end">Back</a>
                    </h4>
                </div>
                <div class="card-body">
                    <form action="code.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="">select catagory</label>
                            <select class="form-select mb-3" name="product_id" id="product_id">
                                <option value="">Select Category</option>
                                <?php
                                $products = getAll('products');
                                if (mysqli_num_rows($products) > 0) {
                                    foreach ($products as $item) {
                                    ?>
                                        <option value= "<?= $item['id'] ?>"<?= $data['category'] == $item['id'] ? 'selected' : '' ?>><?= $item['category'] ?></option>
                                    <?php
                                    }
                                } else {
                                    echo "<option value=''>No categories available</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <input type="hidden" name="product_id" value="<?= $data['id'] ?>">
                                <label for="product_name" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="product_name" name="product_name" value="<?= $data['name'] ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_category" class="form-label">Product Category</label>
                                <select class="form-select" id="product_category" name="product_category" required>
                                    <option value="">Select Category</option>
                                    <option value="<?= $data['category'] == $item['id'] ? 'selected' : '' ?>" selected><?= $data['category'] ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_price" class="form-label">Product Price</label>
                                <input type="number" class="form-control" id="product_price" name="product_price" value="<?= $data['price'] ?>" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="product_description" class="form-label">Product Description</label>
                                <textarea class="form-control" id="product_description" name="product_description" rows="3"
                                    required><?= $data['description'] ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 form-check">
                                <label for="status" class="form-check-label">Status</label>
                                <input type="radio" class="form-check-input" id="status" name="status" value="1" <?= $data['status'] == '1' ? 'checked' : '' ?>>
                                <label for="status" class="form-check-label">Visible</label>
                                <input type="radio" class="form-check-input" id="status" name="status" value="0" <?= $data['status'] == '0' ? 'checked' : '' ?>>
                                <label for="status" class="form-check-label">Hidden</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="image" class="form-label">Upload Product Image</label>
                                <input type="file" class="form-control p-2" id="upload" name="image">
                                <label for="Current Image" class="form-label">Current image</label>
                                <input type="hidden" name="old_image" value="<?= $data['image'] ?>">
                                <input type="hidden" name="product_id" value="<?= $data['id'] ?>">
                                <img src="../img/<?= $data['image'] ?>" height="100px" width="100px" alt="">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary" name="update_product">Save</button>
                            </div>
                    </div>
                    </form>
                </div>
                </div>
                <?php
                } else {
                    echo 'Product not found';
                }
            } else {
                echo "<div class='alert alert-danger'>No product ID provided.</div>";
            }
            ?>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>