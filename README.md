# ShopX – Animated PHP E-Commerce Website

A complete, production-ready PHP e-commerce website with modern animated UI/UX, secure authentication, shopping cart, and admin panel.

## 🌟 Features

- ✨ Modern animated UI with fade-up, hover effects, and scroll reveals
- 🔐 Secure session-based authentication with password hashing
- 🛒 Full shopping cart functionality with AJAX
- 💳 Checkout flow with order management
- 👤 User registration and login system
- 🛡️ Admin panel with glassmorphism design
- 📱 Mobile-responsive design
- 🎨 Premium color palette and design system
- 🔔 Toast notification system
- 📦 12 sample products with AI-generated images

## 🚀 Quick Start

### Prerequisites

- XAMPP (Apache + MySQL + PHP 8+)
- Web browser

### Installation

1. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache and MySQL

2. **Import Database**

   ```bash
   # Open phpMyAdmin: http://localhost/phpmyadmin
   # Create new database: shopx_db
   # Import: shopx_database.sql
   ```

   Or via command line:

   ```bash
   mysql -u root -p
   CREATE DATABASE shopx_db;
   USE shopx_db;
   SOURCE "c:/xampp/htdocs/ShopX - E-Commerce Website/shopx_database.sql";
   ```

3. **Access the Website**
   - Homepage: `http://localhost/ShopX - E-Commerce Website/`
   - Admin Panel: `http://localhost/ShopX - E-Commerce Website/admin/`

## 🔑 Default Credentials

### Admin Login

- Email: `admin@shopx.com`
- Password: `admin123`

### Test User

- Email: `user@shopx.com`
- Password: `user123`

## 📁 Project Structure

```
ShopX - E-Commerce Website/
├── admin/                  # Admin panel
│   ├── dashboard.php       # Admin dashboard
│   ├── products.php        # Product management
│   ├── orders.php          # Order management
│   ├── login.php           # Admin login
│   └── logout.php          # Admin logout
├── assets/
│   ├── css/
│   │   ├── style.css       # Global styles
│   │   └── animations.css  # Animation library
│   ├── js/
│   │   ├── main.js         # Core JavaScript
│   │   ├── cart.js         # Cart functionality
│   │   └── toast.js        # Toast notifications
│   └── images/
│       └── products/       # Product images
├── config/
│   └── config.php          # Database configuration
├── includes/
│   ├── functions.php       # Utility functions
│   ├── header.php          # Reusable header
│   └── footer.php          # Reusable footer
├── user/
│   ├── register.php        # User registration
│   ├── login.php           # User login
│   └── logout.php          # User logout
├── index.php               # Homepage
├── product.php             # Product detail page
├── cart.php                # Shopping cart
├── cart_handler.php        # Cart AJAX handler
├── checkout.php            # Checkout page
├── place_order.php         # Order processing
├── order_success.php       # Order confirmation
└── shopx_database.sql      # Database schema
```

## 🎨 Design Features

### Color Palette

- Primary: `#6366f1` (Indigo)
- Secondary: `#22c55e` (Green)
- Dark: `#0f172a` (Slate)
- Light: `#f8fafc` (Gray)

### Animations

- Navbar slide-down on page load
- Product cards fade-up on scroll
- Hover lift and scale effects
- Animated add-to-cart buttons
- Checkout progress bar animation
- Glassmorphism admin dashboard
- Toast notifications

## 🔒 Security Features

- Password hashing with `PASSWORD_BCRYPT`
- SQL injection protection via prepared statements
- XSS protection via `htmlspecialchars()`
- Session security with `session_regenerate_id()`
- Input validation and sanitization
- CSRF token support (ready for implementation)

## 📊 Database Schema

### Tables

- `users` - Customer accounts
- `admin` - Admin accounts
- `products` - Product catalog
- `orders` - Customer orders
- `order_items` - Order line items

## 🛠️ Technology Stack

- **Backend**: PHP 8 + MySQL
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Server**: Apache (XAMPP)
- **Authentication**: Session-based
- **Database**: MySQL with PDO

## 📱 Responsive Design

- Mobile-first approach
- Breakpoints: 480px, 768px, 1024px
- Responsive navigation menu
- Adaptive product grid
- Touch-friendly interfaces

## 🚧 Future Enhancements

- Payment gateway integration (Stripe/PayPal)
- Product search and filtering
- User order history page
- Admin product add/edit/delete forms
- Email notifications
- Product reviews and ratings
- Wishlist functionality
- Advanced analytics dashboard

## 📝 License

This project is open-source and available for educational purposes.

## 👨‍💻 Developer

Built with ❤️ using modern web development practices.

---

**Note**: Change default admin password after first login for security!
