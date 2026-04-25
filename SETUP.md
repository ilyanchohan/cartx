# CartX Setup Guide

## ⚡ Quick Setup (5 minutes)

### Step 1: Prepare Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create new database: `cartx_db`
3. Click on `cartx_db` and go to SQL tab
4. Copy and paste contents of `setup.sql`
5. Click "Go" to execute

### Step 2: Verify Database Connection
1. Edit `config/db.php`
2. Update your database credentials if needed:
   ```php
   $host = 'localhost';      // Your MySQL host
   $db = 'cartx_db';         // Your database name
   $user = 'root';           // Your MySQL username
   $pass = '';               // Your MySQL password
   ```
3. Save and close

### Step 3: Create Image Directory
```bash
# Windows (CMD)
mkdir assets\images

# macOS/Linux
mkdir -p assets/images
chmod 755 assets/images
```

### Step 4: Access the Application
- **Frontend**: http://localhost/cartx/
- **Admin Panel**: http://localhost/cartx/admin/

### Step 5: Change Admin Password (IMPORTANT!)
1. Go to http://localhost/cartx/admin/
2. Login with:
   - Email: `admin@cartx.local`
   - Password: `admin123`
3. Go to "Admins" tab
4. Delete the default admin
5. Add new admin with secure password

## 📋 File Checklist

### Core Configuration
- [x] `config/db.php` - Database connection
- [x] `setup.sql` - Database schema and sample data
- [x] `.htaccess` - Apache configuration
- [x] `admin/.htaccess` - Admin security

### Frontend Files
- [x] `includes/header.php` - Navigation and head
- [x] `includes/footer.php` - Footer and closing tags
- [x] `index.php` - Home page
- [x] `products.php` - Shop page
- [x] `product.php` - Product detail page
- [x] `cart_action.php` - Cart AJAX endpoint
- [x] `checkout.php` - Checkout form
- [x] `thankyou.php` - Order confirmation
- [x] `contact.php` - Contact form

### Admin Files
- [x] `admin/login.php` - Admin authentication
- [x] `admin/index.php` - Dashboard
- [x] `admin/products.php` - Product management
- [x] `admin/orders.php` - Order management
- [x] `admin/order_items.php` - Order details
- [x] `admin/users.php` - Customer list
- [x] `admin/admins.php` - Admin management
- [x] `admin/contacts.php` - Message management
- [x] `admin/logout.php` - Logout handler

### Assets
- [x] `assets/css/style.css` - Frontend styles
- [x] `assets/css/admin.css` - Admin styles
- [x] `assets/js/main.js` - Frontend JavaScript
- [x] `assets/js/admin.js` - Admin JavaScript
- [x] `assets/images/` - Product images folder

### Documentation
- [x] `README.md` - Full documentation
- [x] `EXAMPLES.md` - Code examples and API
- [x] `SETUP.md` - This file

## 🔑 Default Credentials

**Admin Access:**
- Email: `admin@cartx.local`
- Password: `admin123`

⚠️ **CHANGE THIS IMMEDIATELY IN PRODUCTION!**

## 🗂️ Sample Data

The database includes 8 sample sneaker products:
1. Air Force 1 Classic White - $89.99
2. Jordan 1 Retro High OG - $169.99
3. Yeezy 350 V2 Black - $199.99
4. Nike Blazer Mid Vintage - $99.99
5. Adidas Ultraboost 22 - $179.99
6. New Balance 990v6 - $184.99
7. Puma RS-X Trophy - $89.99
8. Vans Old Skool Classic - $54.99

## 🎯 First Actions

1. **Upload Product Images**
   - Save images to `assets/images/`
   - Update product image filenames in admin
   - Recommended: 500x500px or larger

2. **Customize Contact Settings**
   - Edit `contact.php` SMTP settings
   - Update email sender info
   - Test email functionality

3. **Update Store Info**
   - Store name, logo, colors
   - Links in navbar and footer
   - Contact information

4. **Configure Payment** (if needed)
   - Add payment gateway integration
   - Update checkout process
   - Add payment verification

## 🔐 Security Checklist

- [ ] Change admin password
- [ ] Verify database password security
- [ ] Enable HTTPS/SSL (production)
- [ ] Set proper file permissions
- [ ] Configure firewall rules
- [ ] Set up automated backups
- [ ] Enable error logging
- [ ] Disable debug mode
- [ ] Configure CORS headers
- [ ] Set up rate limiting

## 📊 Admin Features Overview

### Dashboard
- View key statistics
- See recent orders
- Quick navigation

### Products
- Add new products with images
- Edit product details
- Delete products
- Sort and filter with DataTables

### Orders
- View all orders
- Update order status (pending → shipped → delivered)
- View order items and details
- Customer information

### Users
- See all customers
- Total orders per customer
- Total revenue per customer
- Sort by spending

### Admins
- Manage admin users
- Add new admins with secure passwords
- Delete admins (can't delete self)
- Track who has access

### Messages
- View contact form submissions
- Read full messages
- Delete messages
- Filter by date

## 📱 Frontend Features

### Shopping
- Browse all products with search
- View product details
- Add to cart (AJAX)
- Real-time cart count

### Cart Management
- Add/remove items
- Update quantities
- View cart total
- Persistent session-based storage

### Checkout
- Shipping information form
- Order summary
- Order confirmation with email

### Contact
- Message form
- Email notification to customer
- Saved in database

## 🚀 Performance Tips

1. **Image Optimization**
   - Compress images before upload
   - Use appropriate file formats
   - Consider lazy loading for product images

2. **Database**
   - Regular backups
   - Optimize indexes
   - Archive old orders periodically

3. **Caching**
   - Cache product listings
   - Cache frequently accessed queries
   - Use browser caching for assets

4. **Code**
   - Minimize CSS/JS
   - Use prepared statements
   - Handle errors gracefully

## 🐛 Debugging

### Enable Error Logging
Edit `config/db.php` and add:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../error.log');
```

### Check Logs
Look for `error.log` in root directory

### Browser Console
- Press F12 to open developer tools
- Check Console for JS errors
- Check Network tab for failed requests

## 📚 Resources

- **PHP**: https://www.php.net/
- **MySQL**: https://dev.mysql.com/doc/
- **PDO**: https://www.php.net/manual/en/book.pdo.php
- **JavaScript**: https://developer.mozilla.org/en-US/docs/Web/JavaScript
- **CSS**: https://developer.mozilla.org/en-US/docs/Web/CSS
- **DataTables**: https://datatables.net/
- **PHPMailer**: https://github.com/PHPMailer/PHPMailer

## 🆘 Getting Help

1. **Check documentation** in README.md and EXAMPLES.md
2. **Review code comments** in each PHP file
3. **Check error logs** for specific issues
4. **Verify configuration** in config/db.php
5. **Test in isolation** to identify the problem

## ✅ Testing Workflow

1. Add a test product
2. Add product to cart
3. Proceed to checkout
4. Complete order
5. Verify order in admin
6. Send test message via contact
7. View message in admin
8. Add new admin user
9. Login as new admin
10. Test all admin features

## 🎉 You're Ready!

CartX is now ready for use. Start by:

1. Logging into the admin panel
2. Adding products with images
3. Configuring email settings
4. Customizing the design
5. Testing the entire flow

Enjoy building your sneaker store! 🚀

---

**Need help?** Check the inline comments in each PHP file for detailed documentation.
