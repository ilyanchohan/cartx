<?php
require_once '../config/db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: /cartx/admin/login.php');
    exit;
}

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if (!$order_id) {
    header('Location: /cartx/admin/orders.php');
    exit;
}

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: /cartx/admin/orders.php');
    exit;
}

// Fetch order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Items - CartX Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/cartx/assets/css/admin.css">
</head>
<body>

<div class="admin-container">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <h1>CARTX</h1>
        <ul class="admin-nav">
            <li><a href="/cartx/admin/index.php">Dashboard</a></li>
            <li><a href="/cartx/admin/products.php">Products</a></li>
            <li><a href="/cartx/admin/orders.php" class="active">Orders</a></li>
            <li><a href="/cartx/admin/users.php">Users</a></li>
            <li><a href="/cartx/admin/admins.php">Admins</a></li>
            <li><a href="/cartx/admin/contacts.php">Messages</a></li>
            <li><a href="/cartx/index.php">← Back to Store</a></li>
        </ul>
        <div class="admin-logout">
            <a href="logout.php">Logout</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">
        <div class="admin-header">
            <div>
                <h1>Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h1>
                <p style="color: #666; margin-top: 0.5rem;">
                    <?php echo htmlspecialchars($order['customer_name']); ?> | <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                </p>
            </div>
            <a href="/cartx/admin/orders.php" class="btn btn-primary">← Back to Orders</a>
        </div>

        <div class="admin-content">
            <!-- ORDER DETAILS -->
            <div style="background-color: var(--color-light-gray); padding: 2rem; border-radius: 2px; margin-bottom: 2rem;">
                <h2 style="font-size: 1.25rem; margin-bottom: 1rem;">Order Information</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div>
                        <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                    </div>
                    <div>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                        <p><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                        <p><strong>ZIP:</strong> <?php echo htmlspecialchars($order['zip']); ?></p>
                    </div>
                </div>
            </div>

            <!-- ORDER ITEMS TABLE -->
            <h2 style="font-size: 1.25rem; margin-bottom: 1rem;">Items</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        foreach ($order_items as $item):
                            $subtotal = $item['quantity'] * $item['unit_price'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>$<?php echo number_format($item['unit_price'], 2); ?></td>
                                <td>$<?php echo number_format($subtotal, 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- ORDER TOTAL -->
            <div style="text-align: right; margin-top: 2rem; padding: 2rem; background-color: var(--color-dark-gray); color: white; border-radius: 2px;">
                <div style="font-size: 1.5rem;">
                    <strong>Order Total:</strong> 
                    <span style="color: var(--color-yellow); font-size: 2rem;">$<?php echo number_format($order['total'], 2); ?></span>
                </div>
                <p style="margin-top: 1rem; color: #ccc;">
                    <strong>Status:</strong> 
                    <span style="text-transform: uppercase; background: #ffc107; color: black; padding: 0.25rem 0.75rem; font-weight: 600;">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </span>
                </p>
            </div>
        </div>
    </main>
</div>

</body>
</html>
