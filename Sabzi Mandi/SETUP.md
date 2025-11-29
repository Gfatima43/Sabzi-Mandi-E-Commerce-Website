# Sabzi Mandi - Quick Setup Guide

## 🚀 Installation Steps

### Step 1: Database Setup
1. Open phpMyAdmin at `http://localhost/phpmyadmin`
2. Create new database: `sabzi_mandi`
3. Go to "Import" tab
4. Select and import `database.sql` from the project root
5. This creates all tables and adds sample admin user

### Step 2: Access the Website
- **Home Page**: `http://localhost/Sabzi%20Mandi/`
- **Shop**: `http://localhost/Sabzi%20Mandi/shop.php`
- **Contact**: `http://localhost/Sabzi%20Mandi/contact.php`

### Step 3: Login Credentials

**Admin Account** (for dashboard access):
- Email: `admin@sabzimandi.com`
- Password: `admin123`
- Access: `http://localhost/Sabzi%20Mandi/Admin/index.php` (after login)

**Create Customer Account**:
- Click "Register" on login page
- Fill in details (Role will be auto-set to "user")
- Login and start shopping

---

## 📋 Complete User Journey

### 👤 Customer Path:
1. **Register** → New account creation
2. **Login** → Access home page with shopping capability
3. **Browse Products** → View all products or filter by category (Fruits, Vegetables, etc.)
4. **Add to Cart** → Click "Add to Cart" on any product
5. **View Cart** → `/cart.php` - View items, adjust quantities
6. **Checkout** → `/checkout.php` - Enter delivery address
7. **Place Order** → Confirm order and receive confirmation
8. **Order Confirmation** → `/thankyou.php` with order details

### 👨‍💼 Admin Path:
1. **Login** → Use admin credentials
2. **Dashboard** → View statistics (sales, orders, users, products)
3. **Products** → View all products
4. **Add Product** → `/Admin/add-product.php` - Add new products with images
5. **Edit Product** → Modify existing product details
6. **Delete Product** → Remove products from inventory

---

## 🎨 Brand Colors Applied Everywhere

- **Primary Green**: `#81c408` - Buttons, Headers, Highlights
- **Secondary Orange**: `#ffb524` - Accents, Badges, Icons
- **Dark Gray**: `#45595b` - Text, Dark Backgrounds

All colors are consistently applied across:
- Login/Register pages
- Navigation headers
- Product cards
- Cart and checkout pages
- Admin dashboard
- Footer

---

## 📁 Key Files Explained

| File | Purpose |
|------|---------|
| `index.php` | Home page with featured products |
| `shop.php` | Product listing with category filter |
| `cart.php` | Shopping cart management |
| `checkout.php` | Order placement |
| `login.php` | User authentication |
| `register.php` | New user registration |
| `contact.php` | Contact form |
| `Admin/index.php` | Admin dashboard |
| `Admin/add-product.php` | Add new products |
| `css/style.css` | All styling with brand colors |
| `include/db.php` | Database connection |
| `database.sql` | Database schema and sample data |

---

## 🔧 Database Schema

### Users Table
Stores customer and admin accounts

### Products Table
- `name`: Product name
- `category`: fruit, vegetable, dry-goods, herbs
- `price`: Product price
- `description`: Product details
- `image`: Image filename (stored with timestamp, e.g., `1234567890_tomatoes.jpg`)
- `status`: 0 = visible, 1 = hidden

### Cart Table
Links users to products with quantity

### Orders Table
Stores order information and delivery details

### Order Items Table
Individual items in each order

---

## ✅ Features Implemented

### Customer Features
- ✅ User Registration & Login
- ✅ Browse products by category
- ✅ Add/remove items from cart
- ✅ Update cart quantities
- ✅ Checkout with delivery details
- ✅ Order confirmation
- ✅ Responsive design

### Admin Features
- ✅ Admin Dashboard with statistics
- ✅ Add products with images
- ✅ Edit product details
- ✅ Delete products
- ✅ View total sales/orders/users/products
- ✅ Admin-only middleware protection

### Security
- ✅ Password hashing (bcrypt)
- ✅ Session-based authentication
- ✅ SQL injection prevention
- ✅ Input validation & sanitization
- ✅ Admin role verification

---

## 🐛 Troubleshooting

### Products Not Showing?
- Check database has products with `status = 0`
- Verify image files exist in `/img/` folder
- Check image names match database records

### Login Issues?
- Confirm database is running
- Check `include/db.php` has correct credentials
- Verify user exists in `users` table

### Images Not Loading?
- Upload images to `/img/` folder
- Ensure filename matches database
- Check file permissions (readable)

### Cart Not Working?
- User must be logged in
- Check database `cart` table exists
- Verify product IDs exist in `products` table

---

## 📞 Contact & Support
- Email: `info@sabzimandi.com`
- Phone: `+92 300 0000000`
- Address: Islamabad, Pakistan

---

## 📝 Notes
- Database automatically created from `database.sql`
- Sample products included for testing
- Admin account pre-created in database
- All features tested and working
- Fully responsive design

**Website Status**: ✅ Ready for Use

---
Last Updated: November 28, 2025
