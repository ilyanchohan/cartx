# CartX API & Usage Examples

## Frontend API

### Add Product to Cart (AJAX)

```javascript
fetch('/cartx/cart_action.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        action: 'add',
        product_id: 1,
        quantity: 2
    })
})
.then(response => response.json())
.then(data => {
    console.log(data.success); // true/false
    console.log(data.cart_count); // Total items in cart
    console.log(data.message); // Response message
});
```

### Remove Product from Cart

```javascript
fetch('/cartx/cart_action.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        action: 'remove',
        product_id: 1
    })
})
.then(response => response.json())
.then(data => console.log(data));
```

### Update Cart Item Quantity

```javascript
fetch('/cartx/cart_action.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        action: 'update',
        product_id: 1,
        quantity: 5
    })
})
.then(response => response.json())
.then(data => console.log(data));
```

### Clear Entire Cart

```javascript
fetch('/cartx/cart_action.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        action: 'clear'
    })
})
.then(response => response.json())
.then(data => console.log(data));
```

## Database Queries

### Get All Products

```php
<?php
require_once 'config/db.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

foreach ($products as $product) {
    echo htmlspecialchars($product['name']) . " - $" . number_format($product['price'], 2);
}
?>
```

### Search Products

```php
<?php
require_once 'config/db.php';

$search = "Jordan";
$stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
$stmt->execute(['%' . $search . '%', '%' . $search . '%']);
$results = $stmt->fetchAll();
?>
```

### Get Customer Orders

```php
<?php
require_once 'config/db.php';

$email = 'customer@example.com';
$stmt = $pdo->prepare("SELECT * FROM orders WHERE email = ? ORDER BY created_at DESC");
$stmt->execute([$email]);
$orders = $stmt->fetchAll();
?>
```

### Get Order Details with Items

```php
<?php
require_once 'config/db.php';

$order_id = 1;
$stmt = $pdo->prepare("
    SELECT o.*, oi.quantity, oi.unit_price, p.name 
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order_details = $stmt->fetchAll();
?>
```

### Calculate Revenue

```php
<?php
require_once 'config/db.php';

// Total revenue
$stmt = $pdo->query("SELECT SUM(total) as revenue FROM orders");
$revenue = $stmt->fetch()['revenue'];

// Revenue by month
$stmt = $pdo->query("
    SELECT DATE_TRUNC('month', created_at) as month, SUM(total) as revenue 
    FROM orders 
    GROUP BY DATE_TRUNC('month', created_at)
");
$monthly_revenue = $stmt->fetchAll();
?>
```

### Top Selling Products

```php
<?php
require_once 'config/db.php';

$stmt = $pdo->query("
    SELECT p.id, p.name, p.price, SUM(oi.quantity) as total_sold
    FROM products p
    JOIN order_items oi ON p.id = oi.product_id
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 10
");
$top_products = $stmt->fetchAll();
?>
```

## Admin Authentication

### Login Process

```php
<?php
require_once 'config/db.php';
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
$stmt->execute([$email]);
$admin = $stmt->fetch();

if ($admin && password_verify($password, $admin['password'])) {
    $_SESSION['admin'] = [
        'id' => $admin['id'],
        'name' => $admin['name'],
        'email' => $admin['email']
    ];
    // Redirect to dashboard
} else {
    // Invalid credentials
}
?>
```

### Check Admin Session

```php
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: /cartx/admin/login.php');
    exit;
}

// User is authenticated
$admin_name = $_SESSION['admin']['name'];
?>
```

## Form Submission Examples

### Add Product (Admin)

```html
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="save_product" value="1">
    
    <input type="text" name="name" required placeholder="Product Name">
    <textarea name="description" required></textarea>
    <input type="number" name="price" step="0.01" required>
    <input type="number" name="stock" required>
    <input type="file" name="image_file" accept="image/*">
    
    <button type="submit">Save Product</button>
</form>
```

### Create Order (Checkout)

```html
<form method="POST">
    <input type="text" name="name" required placeholder="Full Name">
    <input type="email" name="email" required>
    <input type="tel" name="phone" placeholder="Phone">
    <input type="text" name="address" required>
    <input type="text" name="city" required>
    <input type="text" name="zip" required>
    
    <button type="submit">Complete Order</button>
</form>
```

## Session Cart Structure

```php
<?php
// Cart structure
$_SESSION['cart'] = [
    1 => [
        'name' => 'Air Force 1',
        'price' => 89.99,
        'quantity' => 2,
        'image' => 'af1.jpg'
    ],
    2 => [
        'name' => 'Jordan 1 Retro',
        'price' => 169.99,
        'quantity' => 1,
        'image' => 'jordan1.jpg'
    ]
];

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

echo "Cart Total: $" . number_format($total, 2);
?>
```

## Error Handling Examples

### PDO Error Handling

```php
<?php
try {
    $stmt = $pdo->prepare("INSERT INTO products (name, price) VALUES (?, ?)");
    $stmt->execute(['Product', 99.99]);
    
    // Success
    $last_id = $pdo->lastInsertId();
} catch (PDOException $e) {
    // Log error securely
    error_log($e->getMessage());
    
    // Show user-friendly message
    echo "An error occurred. Please try again.";
}
?>
```

### Validation Example

```php
<?php
$errors = [];

if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address";
}

if (empty($_POST['password']) || strlen($_POST['password']) < 8) {
    $errors[] = "Password must be at least 8 characters";
}

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo htmlspecialchars($error) . "<br>";
    }
} else {
    // Process form
}
?>
```

## Security Examples

### Prevent SQL Injection

```php
<?php
// ❌ WRONG - Vulnerable to SQL injection
$stmt = $pdo->query("SELECT * FROM products WHERE name = '" . $_GET['search'] . "'");

// ✅ CORRECT - Uses prepared statements
$stmt = $pdo->prepare("SELECT * FROM products WHERE name = ?");
$stmt->execute([$_GET['search']]);
?>
```

### Prevent XSS

```php
<?php
// ❌ WRONG - Vulnerable to XSS
echo "Welcome " . $_POST['name'];

// ✅ CORRECT - Uses htmlspecialchars
echo "Welcome " . htmlspecialchars($_POST['name']);
?>
```

### Secure Password Handling

```php
<?php
// Hashing password
$password = $_POST['password'];
$hashed = password_hash($password, PASSWORD_BCRYPT);

// Store $hashed in database

// Verifying password
if (password_verify($_POST['password'], $stored_hash)) {
    // Password is correct
} else {
    // Password is incorrect
}
?>
```

## Testing Checklist

- [ ] Create a new admin user
- [ ] Login to admin panel
- [ ] Add a product with image
- [ ] Edit product details
- [ ] Delete a product
- [ ] Add item to cart
- [ ] Update cart quantity
- [ ] Remove from cart
- [ ] Complete checkout
- [ ] View order in admin
- [ ] Update order status
- [ ] Send contact message
- [ ] View message in admin
- [ ] Search products
- [ ] Test responsive design on mobile

## Common Issues & Solutions

### Image Upload Not Working
- Check permissions: `chmod 755 assets/images/`
- Verify file upload size in php.ini
- Check form has `enctype="multipart/form-data"`

### Cart Not Persisting
- Verify `session_start()` is called
- Check cookies are enabled
- Verify SESSION directory is writable

### Database Connection Fails
- Check db.php credentials
- Verify MySQL is running
- Ensure cartx_db database exists

### Admin Login Issues
- Verify admin record in admins table
- Check password hash is valid
- Clear browser cookies

---

**More examples and documentation available in each file's comments.**
