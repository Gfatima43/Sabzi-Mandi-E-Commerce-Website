# Sabzi Mandi Configuration Guide

## Database Configuration

Edit: `include/db.php`

```php
<?php
// Database connection
$localhost = 'localhost';      // Change if using remote server
$username = 'root';            // Your MySQL username
$password = '';                // Your MySQL password
$dbname = 'sabzi_mandi';       // Database name

$conn = mysqli_connect($localhost, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

### For Remote Server:
```php
$localhost = 'your-server.com';
$username = 'your_username';
$password = 'your_password';
$dbname = 'your_database_name';
```

---

## Admin Access

### Creating New Admin Users

Option 1: PhpMyAdmin (Manual)
```sql
INSERT INTO users (name, email, password, role) 
VALUES ('Admin Name', 'admin@example.com', SHA2('password123', 256), 'admin');
```

Option 2: Register + Database Update
```sql
UPDATE users SET role='admin' WHERE email='your@email.com';
```

---

## Image Configuration

### Upload Settings

File: `Admin/code.php` - Image Upload Configuration

Current Settings:
- Location: `/img/` folder
- Naming: `timestamp_filename.jpg` (automatic)
- Example: `1701129600_tomatoes.jpg`

To change image folder:
```php
$image_path = '../custom-folder/' . $image;  // Line ~38
```

---

## Email Configuration (Future)

To enable email notifications, add to `checkout.php`:

```php
<?php
// Send confirmation email
$to = $_SESSION['email'];
$subject = 'Order Confirmation - Sabzi Mandi #' . $order_id;
$message = "Your order has been placed successfully!";
mail($to, $subject, $message);
?>
```

---

## Category Management

To add new product categories:

### Step 1: Admin Side
In `Admin/add-product.php`, update dropdown:
```html
<select class="form-select" id="product_category" name="product_category" required>
    <option value="" selected>Select Category</option>
    <option value="fruit">Fruit</option>
    <option value="vegetable">Vegetable</option>
    <option value="dry-goods">Dry Goods</option>
    <option value="herbs">Herbs & Spices</option>
    <option value="your-new-category">New Category</option>
</select>
```

### Step 2: Shop Filter
In `shop.php`, add to filter links:
```html
<a href="shop.php?category=your-new-category">
    <i class="fas fa-icon me-2"></i>New Category
</a>
```

---

## Payment Gateway Integration (Future)

To add payment processing, modify `checkout.php`:

```php
<?php
// Add payment gateway
if ($_POST['payment_method'] == 'stripe') {
    // Include Stripe SDK
    require_once 'vendor/autoload.php';
    \Stripe\Stripe::setApiKey('your-stripe-key');
    
    // Process payment
    $charge = \Stripe\Charge::create(array(
        "amount" => $grand_total * 100,
        "currency" => "pkr",
        "source" => $_POST['stripeToken'],
        "description" => "Order #" . $order_id
    ));
}
?>
```

---

## Email Notifications

### Order Confirmation Email Template

Create: `email/order-confirmation.html`

```html
<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body>
    <h1>Thank you for your order!</h1>
    <p>Order ID: {{ORDER_ID}}</p>
    <p>Total Amount: Rs {{TOTAL}}</p>
    <p>Delivery Address: {{ADDRESS}}</p>
</body>
</html>
```

---

## SMS Integration (Future)

For WhatsApp/SMS notifications, integrate Twilio:

```php
<?php
require_once 'vendor/twilio/sdk/Twilio/Rest.php';

$client = new Twilio\Rest\Client('ACCOUNT_SID', 'AUTH_TOKEN');
$message = $client->messages->create(
    $_SESSION['phone'],
    array("body" => "Order confirmed! ID: " . $order_id)
);
?>
```

---

## Security Hardening

### 1. Enable HTTPS
In `index.php` header:
```php
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit();
}
```

### 2. Set Session Timeout
In `Authority/auth.php`:
```php
ini_set('session.gc_maxlifetime', 3600); // 1 hour
session_set_cookie_params(3600);
```

### 3. CSRF Protection
Add token to forms:
```php
session_start();
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// In form
echo '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';

// On submit
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token invalid');
}
```

---

## API Integration

### REST API for Mobile App

Create: `api/products.php`

```php
<?php
header('Content-Type: application/json');
require_once '../include/db.php';

if ($_GET['action'] == 'list') {
    $result = mysqli_query($conn, "SELECT * FROM products WHERE status=0");
    $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
    echo json_encode($products);
}
?>
```

---

## Performance Optimization

### 1. Database Indexes
Already implemented in `database.sql`:
- Email index on users table
- Category index on products table
- Status index on products table
- Foreign key indexes

### 2. Image Optimization
Recommended image sizes:
- Product images: 400x400px (JPG, 50-100KB)
- Hero images: 1200x600px (JPG, 200KB max)
- Thumbnails: 150x150px (JPG, 20KB)

### 3. Caching
Add to `index.php`:
```php
header('Cache-Control: public, max-age=3600');
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');
```

---

## Backup & Recovery

### Database Backup
```bash
mysqldump -u root -p sabzi_mandi > backup_$(date +%Y%m%d).sql
```

### Restore
```bash
mysql -u root -p sabzi_mandi < backup_20251128.sql
```

---

## Logging

Create: `include/logger.php`

```php
<?php
function logActivity($action, $details) {
    $log_file = '../logs/' . date('Y-m-d') . '.log';
    $message = '[' . date('H:i:s') . '] ' . $action . ': ' . $details . "\n";
    file_put_contents($log_file, $message, FILE_APPEND);
}
?>
```

Usage:
```php
logActivity('LOGIN', 'User: ' . $_SESSION['email']);
logActivity('ORDER', 'Order ID: ' . $order_id);
```

---

## Monitoring & Alerts

### Database Connection Check
```php
if (!$conn) {
    $subject = 'Database Connection Failed';
    mail('admin@example.com', $subject, 'Check database immediately!');
    die('Database error');
}
```

### Low Stock Alert
```php
$low_stock = mysqli_query($conn, "SELECT * FROM products WHERE quantity < 5");
if (mysqli_num_rows($low_stock) > 0) {
    // Send alert to admin
}
```

---

## Server Requirements

### Minimum
- PHP: 7.2+
- MySQL: 5.5+
- Apache: 2.4+
- RAM: 512MB
- Storage: 1GB

### Recommended
- PHP: 8.0+
- MySQL: 5.7+
- Apache: 2.4+
- RAM: 2GB+
- Storage: 5GB+
- SSL Certificate

---

## Support & Troubleshooting

### Common Issues

**Problem**: "Connection failed: Unknown MySQL server"
**Solution**: 
- Check MySQL is running
- Verify host, username, password in db.php

**Problem**: "Call to undefined function mysqli_query()"
**Solution**:
- Enable mysqli extension in php.ini
- Restart Apache

**Problem**: Images not uploading
**Solution**:
- Check /img folder permissions (777)
- Verify max upload size in php.ini

---

## Contact & Support
- Admin Email: info@sabzimandi.com
- Support Team: 24/7
- Version: 1.0.0

---
