# Sabzi Mandi - Fresh Vegetables & Fruits E-Commerce Website

## Setup Instructions

### 1. Database Setup
- Open phpMyAdmin
- Create a new database named: `sabzi_mandi`
- Import the `database.sql` file to create all tables
- Default admin credentials:
  - Email: `admin@sabzimandi.com`
  - Password: `admin123`

### 2. File Structure
The website has the following structure:
```
Sabzi Mandi/
├── index.php              (Home page)
├── shop.php               (Products listing)
├── cart.php               (Shopping cart)
├── checkout.php           (Checkout page)
├── contact.php            (Contact page)
├── login.php              (User login)
├── register.php           (User registration)
├── logout.php             (Logout)
├── thankyou.php           (Order confirmation)
├── Admin/                 (Admin dashboard)
│   ├── index.php
│   ├── add-product.php
│   ├── edit-product.php
│   ├── product.php
│   ├── code.php
│   └── includes/
│       ├── header.php
│       └── footer.php
├── assets/                (Common assets)
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   └── sidebar.php
├── Authority/             (Authentication)
│   ├── auth.php
│   └── function.php
├── middleware/            (Middleware)
│   └── adminMiddleware.php
├── include/               (Database connection)
│   └── db.php
├── css/
│   ├── style.css          (Brand colors: #81c408, #ffb524, #45595b)
│   └── bootstrap.min.css
├── js/
│   └── main.js
├── img/                   (Product images - uploaded here)
└── database.sql           (Database schema)
```

### 3. Brand Colors
- **Primary Green**: #81c408 (Buttons, highlights, borders)
- **Secondary Orange**: #ffb524 (Accents, badges)
- **Dark Gray**: #45595b (Text, dark backgrounds)

### 4. User Flow

#### Customer Flow:
1. Register → Login → Home Page → Browse Products → Add to Cart → Checkout → Place Order

#### Admin Flow:
1. Login with admin account → Admin Dashboard → Manage Products → Add/Edit/Delete Products

### 5. Features

#### User Features:
- User Registration & Login
- Browse products by category
- Add products to cart
- View cart and update quantities
- Checkout and place orders
- Order confirmation

#### Admin Features:
- Admin Dashboard with statistics
- Add new products with images
- Edit existing products
- Delete products
- View orders
- View customers
- Dashboard statistics (total sales, orders, users, products)

### 6. Database Tables

**users**
- User registration and authentication data
- Roles: admin, user

**products**
- Product name, category, price, description, image
- Status: 0 (visible), 1 (hidden)

**cart**
- User's shopping cart items
- Links users to products

**orders**
- Order details and delivery information
- Order status tracking

**order_items**
- Individual items in each order
- Product details at time of purchase

### 7. Image Storage
- Product images are stored in: `/img/` folder
- Image names are stored in database in format: `timestamp_filename.jpg`
- When uploading images, the exact URL name is stored in the database

### 8. Configuration
Edit `include/db.php` to configure database connection:
```php
$localhost = 'localhost';
$username = 'root';
$password = '';
$dbname = 'sabzi_mandi';
```

### 9. Important Notes
- Always use `htmlspecialchars()` when displaying user input
- Use `mysqli_real_escape_string()` for database queries
- Passwords are hashed using `password_hash()` with PASSWORD_DEFAULT
- Admin middleware checks for admin role before allowing access to dashboard

### 10. Troubleshooting

**Login not working?**
- Check if database connection is correct
- Verify user exists in database
- Check password is correct

**Products not showing?**
- Ensure status is set to '0' (visible)
- Check images are uploaded to `/img/` folder
- Verify image names in database match actual files

**Cart errors?**
- User must be logged in to use cart
- Check database cart table exists
- Verify product IDs exist in products table

### 11. Security Features
- Password hashing using bcrypt
- Session-based authentication
- Admin middleware protection
- Input validation and sanitization
- SQL injection prevention

## Support
For issues or questions, contact: info@sabzimandi.com

---
**Last Updated**: November 2025
