# CartX - Quick Reference Guide

## 🚀 Common Tasks & Commands

### Database
```sql
-- Check if database exists
SHOW DATABASES;

-- Create database (if needed)
CREATE DATABASE cartx_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- View all products
SELECT * FROM products;

-- View all orders
SELECT * FROM orders;

-- View all admins
SELECT * FROM admins;

-- Count products
SELECT COUNT(*) FROM products;

-- Total revenue
SELECT SUM(total) as revenue FROM orders;

-- Reset admin password (use new hashed password)
UPDATE admins SET password = '$2y$10$HASH_HERE' WHERE email = 'admin@cartx.local';
```

### File Paths
```
Frontend: /cartx/index.php
Shop: /cartx/products.php
Product Detail: /cartx/product.php?id=1
Checkout: /cartx/checkout.php
Contact: /cartx/contact.php

Admin: /cartx/admin/index.php
Admin Login: /cartx/admin/login.php
Products: /cartx/admin/products.php
Orders: /cartx/admin/orders.php
Users: /cartx/admin/users.php
Messages: /cartx/admin/contacts.php
```

### Including Files in PHP
```php
<?php
// Database connection
require_once 'config/db.php';

// Utility functions
require_once 'includes/functions.php';

// Start session
session_start();

// Include header
include 'includes/header.php';

// Include footer
include 'includes/footer.php';
?>
```

### Working with Sessions
```php
<?php
// Start session
session_start();

// Set cart in session
$_SESSION['cart'] = [];

// Check if item in cart
isset($_SESSION['cart'][1])

// Get cart item
$item = $_SESSION['cart'][1];

// Add to cart
$_SESSION['cart'][1] = ['name' => 'Product', 'price' => 99.99, 'quantity' => 1];

// Remove from cart
unset($_SESSION['cart'][1]);

// Clear cart
$_SESSION['cart'] = [];

// Destroy session
session_destroy();

// Check admin logged in
isset($_SESSION['admin'])
?>
```

### Database Operations
```php
<?php
require_once 'config/db.php';

// SELECT
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();

// SELECT with WHERE
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([1]);
$product = $stmt->fetch();

// INSERT
$stmt = $pdo->prepare("INSERT INTO products (name, price) VALUES (?, ?)");
$stmt->execute(['Nike Shoe', 99.99]);
$id = $pdo->lastInsertId();

// UPDATE
$stmt = $pdo->prepare("UPDATE products SET name = ? WHERE id = ?");
$stmt->execute(['New Name', 1]);

// DELETE
$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([1]);

// COUNT
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$count = $stmt->fetch()['count'];
?>
```

### Form Handling
```php
<?php
// Get form input
$name = $_POST['name'] ?? '';
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';

// Validate
if (empty($name)) {
    $error = "Name is required";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email";
}

// Sanitize output
echo htmlspecialchars($name);

// Redirect
header('Location: /cartx/index.php');
exit;
?>
```

### AJAX Requests
```javascript
// GET request
fetch('/cartx/cart_action.php?action=clear')
    .then(response => response.json())
    .then(data => console.log(data));

// POST request
fetch('/cartx/cart_action.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        action: 'add',
        product_id: 1,
        quantity: 2
    })
})
.then(response => response.json())
.then(data => console.log(data));
```

### Admin Authentication
```php
<?php
session_start();

// Check if admin logged in
if (!isset($_SESSION['admin'])) {
    header('Location: /cartx/admin/login.php');
    exit;
}

// Get admin info
$admin_name = $_SESSION['admin']['name'];
$admin_email = $_SESSION['admin']['email'];
?>
```

### Working with Images
```php
<?php
// Save uploaded image
if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
    $file = $_FILES['image'];
    $filename = time() . '_' . $file['name'];
    $upload_path = 'assets/images/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        // Success - store $filename in database
    } else {
        // Error
    }
}
?>
```

### Working with Passwords
```php
<?php
// Hash password
$hashed = password_hash($password, PASSWORD_BCRYPT);

// Verify password
if (password_verify($submitted_password, $hashed)) {
    // Password is correct
} else {
    // Password is incorrect
}
?>
```

### Error Handling
```php
<?php
try {
    // Database operation
    $stmt = $pdo->prepare("INSERT INTO orders VALUES (?, ?)");
    $stmt->execute([$name, $email]);
} catch (PDOException $e) {
    // Log error
    error_log($e->getMessage());
    // Show user friendly message
    echo "An error occurred. Please try again.";
}
?>
```

### Email Sending
```php
<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'localhost';
$mail->Port = 1025;
$mail->setFrom('noreply@cartx.local');
$mail->addAddress($email);
$mail->Subject = 'Order Confirmation';
$mail->Body = 'Your order has been received';
$mail->send();
?>
```

### CSS Tips
```css
/* Theme colors */
:root {
    --color-black: #0a0a0a;
    --color-white: #ffffff;
    --color-yellow: #FFD600;
}

/* Use variables */
background-color: var(--color-black);
color: var(--color-white);

/* Responsive */
@media (max-width: 768px) {
    /* Mobile styles */
}
```

### JavaScript Tips
```javascript
// DOM Selection
document.querySelector('.class');
document.querySelectorAll('.class');
document.getElementById('id');

// Event Listeners
element.addEventListener('click', function() {});
element.addEventListener('submit', function(e) {
    e.preventDefault();
});

// Classes
element.classList.add('class');
element.classList.remove('class');
element.classList.toggle('class');

// Attributes
element.setAttribute('data-id', '123');
element.getAttribute('data-id');
```

---

## 🎯 Most Common Operations

### Add Product
1. Go to admin > Products
2. Click "+ Add Product"
3. Fill in name, description, price, stock
4. Upload image
5. Click "Save Product"

### Create Order (as customer)
1. Browse products
2. Click "Add to Cart"
3. Go to checkout
4. Fill shipping info
5. Click "Complete Order"

### View Order (as admin)
1. Go to admin > Orders
2. Click "View Items" on order
3. See products and quantities

### Update Admin
1. Go to admin > Admins
2. Delete old admin
3. Click "+ Add Admin"
4. Fill info and password
5. Click "Add Admin"

### Add Product Image
1. Go to admin > Products
2. Click "Edit" on product
3. Click "Choose File" and select image
4. Click "Save Product"

---

## 🔧 Configuration Files

### config/db.php
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cartx_db');
```

### includes/header.php
- Change logo text
- Change navigation links
- Change colors (via CSS)

### includes/footer.php
- Change copyright year
- Change footer links
- Add contact info

---

## 📝 Writing New Features

### New Page Template
```php
<?php
require_once 'config/db.php';
$page_title = 'Page Title';
include 'includes/header.php';
?>

<!-- Your content here -->

<?php include 'includes/footer.php'; ?>
```

### New Admin Page Template
```php
<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: /cartx/admin/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="/cartx/assets/css/admin.css">
</head>
<body>
<!-- Admin template -->
</body>
</html>
```

---

## 🐛 Debugging

### Enable Error Display
```php
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
```

### Log Message
```php
<?php
error_log("Debug message");
error_log(print_r($variable, true));
?>
```

### Check Variable
```php
<?php
echo '<pre>';
var_dump($variable);
echo '</pre>';
?>
```

---

## 🚀 Quick Snippets

### Get all products
```php
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll();
```

### Search products
```php
$search = $_GET['q'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ?");
$stmt->execute(['%' . $search . '%']);
$results = $stmt->fetchAll();
```

### Get cart total
```php
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
```

### Display currency
```php
<?php echo '$' . number_format($price, 2); ?>
```

### Format date
```php
<?php echo date('M d, Y', strtotime($date)); ?>
```

### Send JSON response
```php
header('Content-Type: application/json');
echo json_encode(['success' => true, 'data' => $data]);
```

---

**Bookmark this page for quick reference!**
