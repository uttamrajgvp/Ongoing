# DigitalPro - Digital Product Selling Website

A complete, responsive digital product marketplace built with PHP and MySQL. Features include user authentication, product management, shopping cart, payment integration, admin dashboard, and more.

## 🌟 Features

### User Side
- **Authentication System**
  - User registration and login
  - Password reset functionality
  - User profile management

- **Product Browsing**
  - Responsive landing page
  - Product listing with filters (category, price, search)
  - Product detail pages with screenshots
  - Featured products showcase

- **Shopping & Checkout**
  - Shopping cart functionality
  - Coupon/discount code support
  - Multiple payment gateway options (Stripe/Razorpay/PayPal)
  - Secure checkout process

- **Order Management**
  - Order history
  - Secure product downloads with limits
  - Download expiry system (optional)
  - Invoice/receipt download

- **Support**
  - Contact form with ticket system
  - FAQ page
  - Customer support

### Admin Side
- **Dashboard**
  - Sales analytics and reports
  - Revenue tracking
  - Quick statistics overview
  - Top selling products

- **Product Management**
  - Add/Edit/Delete products
  - Upload digital files
  - Multiple product screenshots
  - Category management
  - Featured products

- **Order Management**
  - View all orders with filters
  - Order status management
  - Transaction tracking
  - Refund management

- **User Management**
  - View all users
  - Block/unblock users
  - View purchase history

- **Coupons & Discounts**
  - Create discount codes (flat/percentage)
  - Set expiry dates
  - Usage limits
  - Minimum purchase requirements

- **Support Management**
  - Manage support tickets
  - Respond to user queries
  - FAQ management

- **Settings**
  - Payment gateway configuration
  - Tax settings (GST/VAT)
  - Email notifications
  - Site branding

### Design Features
- **Responsive Design**
  - Mobile-first approach
  - Native app-like experience on mobile
  - Professional desktop layout
  - Adaptive layouts for all screen sizes

- **Dark/Light Mode**
  - System-wide theme toggle
  - Persistent theme preference
  - Smooth transitions

- **Modern UI**
  - Material Design inspired
  - Smooth animations
  - Touch-friendly components
  - Professional styling

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled
- GD library for image processing

## 🚀 Installation

### 1. Clone or Download

```bash
git clone https://github.com/yourusername/digitalpro.git
cd digitalpro
```

Or download and extract the ZIP file to your web server directory (e.g., `htdocs` for XAMPP).

### 2. Database Setup

1. Create a new MySQL database named `digitalpro`

2. Import the database schema:
```bash
mysql -u root -p digitalpro < database/schema.sql
```

Or use phpMyAdmin to import `database/schema.sql`

### 3. Configuration

1. Open `config/database.php` and update database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'digitalpro');
```

2. Open `config/config.php` and update the site URL:

```php
define('SITE_URL', 'http://localhost/digital-pro');
```

### 4. Set Permissions

Ensure the following directories are writable:

```bash
chmod 755 uploads/
chmod 755 uploads/products/
chmod 755 uploads/screenshots/
chmod 755 uploads/avatars/
```

### 5. Default Login

**Admin Account:**
- Email: `admin@digitalpro.com`
- Password: `admin123`

**Important:** Change the admin password immediately after first login!

## 📁 Project Structure

```
digital-pro/
├── admin/              # Admin panel pages
│   ├── includes/       # Admin header/footer
│   ├── dashboard.php   # Admin dashboard
│   ├── products.php    # Product management
│   ├── orders.php      # Order management
│   ├── users.php       # User management
│   ├── coupons.php     # Coupon management
│   ├── support.php     # Support tickets
│   ├── faqs.php        # FAQ management
│   └── settings.php    # Site settings
│
├── api/                # API endpoints
│   ├── cart.php        # Cart operations
│   └── coupon.php      # Coupon validation
│
├── assets/             # Static assets
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript files
│   └── images/         # Images
│
├── classes/            # PHP classes
│   ├── User.php        # User management
│   ├── Product.php     # Product operations
│   ├── Cart.php        # Cart functionality
│   ├── Order.php       # Order processing
│   ├── Category.php    # Category management
│   ├── Coupon.php      # Coupon system
│   └── Support.php     # Support system
│
├── config/             # Configuration files
│   ├── config.php      # General config
│   └── database.php    # Database config
│
├── database/           # Database files
│   └── schema.sql      # Database structure
│
├── includes/           # Common includes
│   ├── header.php      # Site header
│   ├── footer.php      # Site footer
│   └── functions.php   # Helper functions
│
├── uploads/            # Upload directory
│   ├── products/       # Product files
│   ├── screenshots/    # Product images
│   └── avatars/        # User avatars
│
├── index.php           # Homepage
├── products.php        # Product listing
├── product.php         # Product detail
├── cart.php            # Shopping cart
├── checkout.php        # Checkout page
├── payment.php         # Payment processing
├── orders.php          # User orders
├── download.php        # Secure downloads
├── profile.php         # User profile
├── login.php           # Login page
├── signup.php          # Registration
├── forgot-password.php # Password reset
├── faq.php             # FAQ page
├── contact.php         # Contact form
└── README.md           # This file
```

## ⚙️ Configuration

### Payment Gateways

Configure payment gateways in the admin settings panel:

1. **Stripe**
   - Add your Stripe Public Key
   - Add your Stripe Secret Key

2. **Razorpay**
   - Add your Razorpay Key ID
   - Add your Razorpay Key Secret

3. **PayPal**
   - Add your PayPal Client ID
   - Add your PayPal Client Secret
   - Set mode (sandbox/live)

### Email Configuration

Configure SMTP settings in admin panel for email notifications:

- SMTP Host
- SMTP Port
- SMTP Username
- SMTP Password
- Encryption (TLS/SSL)

### Tax Settings

- Set tax percentage
- Configure GST/VAT rates
- Set currency symbol

## 🎨 Customization

### Branding

Update site branding in Admin > Settings:

- Site Name
- Site Logo
- Site Email
- Footer Text

### Theme Colors

Edit `assets/css/style.css` to customize colors:

```css
:root {
    --primary-color: #6366f1;
    --secondary-color: #ec4899;
    /* Add more custom colors */
}
```

## 📱 Mobile Features

### Bottom Navigation

Mobile users get a native-style bottom navigation with:
- Home
- Products
- Cart (with badge)
- Profile

### Touch-Friendly UI

- Large touch targets
- Native-style components
- Smooth scrolling
- Swipe gestures

## 🔒 Security Features

- Password hashing with bcrypt
- CSRF protection
- SQL injection prevention (PDO)
- XSS protection
- Secure file downloads
- Session management
- Input sanitization

## 📊 Analytics

The admin dashboard provides:

- Total revenue
- Order statistics
- Product performance
- User growth
- Sales trends
- Top selling products

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `config/database.php`
   - Ensure MySQL service is running
   - Verify database exists

2. **Upload Directory Errors**
   - Check directory permissions (755)
   - Ensure paths are correct in config

3. **Payment Gateway Issues**
   - Verify API keys are correct
   - Check if gateway is in test/live mode
   - Review error logs

4. **Email Not Sending**
   - Configure SMTP settings
   - Check firewall/port blocking
   - Verify credentials

## 📝 License

This project is open source and available under the MIT License.

## 🤝 Support

For support, email support@digitalpro.com or create an issue in the repository.

## 🔄 Updates

To update:

1. Backup your database
2. Backup your files
3. Pull latest changes
4. Run any database migrations
5. Clear cache

## 👨‍💻 Development

### Local Development

1. Use XAMPP/WAMP/MAMP for local server
2. Enable error reporting in `config/config.php`
3. Use phpMyAdmin for database management

### Contributing

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 🎯 Roadmap

- [ ] Wishlist functionality
- [ ] Product reviews and ratings
- [ ] Social media integration
- [ ] Advanced analytics
- [ ] Multi-language support
- [ ] Cryptocurrency payments
- [ ] Mobile app (React Native)

## 📞 Contact

- Website: https://digitalpro.com
- Email: info@digitalpro.com
- GitHub: https://github.com/digitalpro

---

Built with ❤️ using PHP, MySQL, and modern web technologies.

