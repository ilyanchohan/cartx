# CartX - Premium Sneaker Store

A complete ecommerce platform built with pure PHP 8+, MySQL, and vanilla JavaScript. No frameworks, no dependencies—just clean, efficient code.

## 🎨 Design Theme

- **Color Palette**: Black (#0a0a0a), White (#ffffff), Yellow (#FFD600)
- **Typography**: Space Grotesk (display), Space Mono (monospace)
- **Vibe**: Supreme, Off-White, Yeezy aesthetic—premium and bold
- **Layout**: Dark and white sections with smooth transitions
- **Responsive**: Mobile-first design

## 🚀 Quick Start

### Prerequisites
- PHP 8+
- MySQL 5.7+
- Apache/Nginx with rewrite module enabled
- Composer (already installed via vendor folder)

### Installation

1. **Clone/Copy Files**
   ```bash
   # Navigate to your web root
   cd /xampp/htdocs/cartx
   ```

2. **Setup Database**
   - Open phpMyAdmin
   - Create database: `cartx_db`
   - Import `setup.sql`:
     ```sql
     SOURCE /path/to/setup.sql
     ```

3. **Configure Database**
   - Edit `config/db.php`
   - Set your database credentials
   - Default: `localhost`, `root`, password empty

4. **Create Image Directory**
   ```bash
   mkdir -p assets/images
   chmod 755 assets/images
   ```

5. **Access the Store**
   - Frontend: `http://localhost/cartx/`
   - Admin: `http://localhost/cartx/admin/`
   - Default Admin:
     - Email: `admin@cartx.local`
     - Password: `admin123` (CHANGE THIS!)

## 📁 Project Structure

```
cartx/
├── admin/                 # Admin panel
│   ├── login.php         # Admin login page
│   ├── index.php         # Dashboard
│   ├── products.php      # Product management
│   ├── orders.php        # Order management
│   ├── order_items.php   # Order details
│   ├── users.php         # Customer list
│   ├── admins.php        # Admin user management
│   ├── contacts.php      # Message management
│   └── logout.php        # Logout handler
├── assets/
│   ├── css/
│   │   ├── style.css     # Frontend styles
│   │   └── admin.css     # Admin styles
│   ├── images/           # Product images
│   └── js/
│       ├── main.js       # Frontend JavaScript
│       └── admin.js      # Admin panel JavaScript
├── config/
│   └── db.php            # Database configuration
├── includes/
│   ├── header.php        # Navigation & head
│   └── footer.php        # Footer & closing tags
├── vendor/               # Composer packages (PHPMailer)
├── index.php             # Home page
├── products.php          # Shop page
├── product.php           # Product detail page
├── cart_action.php       # Cart logic (AJAX)
├── checkout.php          # Checkout page
├── thankyou.php          # Order confirmation
├── contact.php           # Contact form
└── setup.sql             # Database setup
```

## 🛍️ Features

### Frontend
- **Home Page**: Hero section, featured products, feature highlights
- **Shop**: Browse all products with search functionality
- **Product Detail**: Full product information with quantity selector
- **Cart**: Add/remove/update items via AJAX
- **Checkout**: Order form with address fields
- **Contact**: Message form with email notification
- **Responsive**: Mobile-optimized design

### Admin Panel
- **Dashboard**: Sales statistics and recent orders
- **Products**: CRUD operations with image upload
- **Orders**: View, manage, and update order status
- **Customers**: Track customer information and spending
- **Admins**: Manage admin user accounts
- **Messages**: View and manage contact form submissions
- **DataTables Integration**: Sortable, searchable tables with pagination

## 🔒 Security Features

- ✅ PDO prepared statements (SQL injection protection)
- ✅ Password hashing with `password_hash()` and `password_verify()`
- ✅ Session-based authentication
- ✅ `htmlspecialchars()` on all output (XSS protection)
- ✅ Admin pages require session validation
- ✅ CSRF tokens ready (implement as needed)

## 💳 Cart System

The cart uses `$_SESSION['cart']` with the following structure:

```php
$_SESSION['cart'] = [
    product_id => [
        'name' => 'Product Name',
        'price' => 99.99,
        'quantity' => 1,
        'image' => 'image.jpg'
    ]
]
```

**Operations via `cart_action.php`:**
- `add`: Add product to cart
- `remove`: Remove product from cart
- `update`: Update quantity
- `clear`: Empty cart

All operations return JSON responses.

## 📧 Email Configuration

The contact form uses **PHPMailer** (already in vendor).

**Current Setup**: Configured for local testing with MailHog
- Edit `contact.php` to change SMTP settings
- For production, use your email service provider

```php
$mail->Host = 'localhost';          // Change to your SMTP host
$mail->SMTPAuth = false;            // Set to true for production
$mail->Port = 1025;                 // Change to 587 or 465
$mail->Username = 'your-email';     // Add for production
$mail->Password = 'your-password';  // Add for production
```

## 🎯 Database Schema

### Products
```sql
- id (INT, PK)
- name (VARCHAR)
- description (TEXT)
- price (DECIMAL)
- stock (INT)
- image (VARCHAR)
```

### Orders
```sql
- id (INT, PK)
- customer_name (VARCHAR)
- email (VARCHAR)
- phone (VARCHAR)
- address (VARCHAR)
- city (VARCHAR)
- zip (VARCHAR)
- total (DECIMAL)
- status (VARCHAR: pending|processing|shipped|delivered|cancelled)
```

### Order Items
```sql
- id (INT, PK)
- order_id (INT, FK)
- product_id (INT, FK)
- quantity (INT)
- unit_price (DECIMAL)
```

### Admins
```sql
- id (INT, PK)
- name (VARCHAR)
- email (VARCHAR, UNIQUE)
- password (VARCHAR - hashed)
```

### Contacts
```sql
- id (INT, PK)
- name (VARCHAR)
- email (VARCHAR)
- message (TEXT)
- created_at (TIMESTAMP)
```

## 🎨 Customization

### Colors
Edit CSS variables in `assets/css/style.css`:
```css
:root {
    --color-black: #0a0a0a;
    --color-white: #ffffff;
    --color-yellow: #FFD600;
}
```

### Fonts
Google Fonts are loaded in `includes/header.php`:
- Space Grotesk (display)
- Space Mono (monospace)

Change these links to use different fonts.

### Product Images
- Upload images to `assets/images/`
- Recommended size: 500x500px or higher
- Supported formats: JPG, PNG, GIF

## 📝 Default Admin Credentials

- **Email**: `admin@cartx.local`
- **Password**: `admin123`

**⚠️ IMPORTANT**: Change these immediately in production!

## 🐛 Troubleshooting

### Images Not Showing
- Check `assets/images/` folder exists
- Verify file permissions (755)
- Check product image filenames in database

### Database Connection Error
- Verify `config/db.php` credentials
- Ensure MySQL is running
- Check database `cartx_db` exists

### Admin Login Fails
- Verify admin account exists in database
- Check password hash in `admins` table
- Clear session cookies and try again

### Email Not Sending
- Check MailHog is running (for local testing)
- Update SMTP settings in `contact.php`
- Check PHP mail settings in php.ini

## 📱 Responsive Breakpoints

- Desktop: 1400px (max-width)
- Tablet: 768px
- Mobile: 480px

## 🚀 Deployment Checklist

- [ ] Change admin credentials
- [ ] Update database credentials in `config/db.php`
- [ ] Configure email settings in `contact.php`
- [ ] Set appropriate file permissions
- [ ] Enable HTTPS/SSL
- [ ] Disable debug mode
- [ ] Set up automated backups
- [ ] Configure error logging

## 📄 License

This project is provided as-is for educational and commercial use.

## 🤝 Support

For questions or issues, refer to the code comments and documentation within each file.

---

**CartX** - Built with ❤️ using pure PHP, no frameworks
