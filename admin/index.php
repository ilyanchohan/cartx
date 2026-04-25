<?php
require_once '../config/db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: /cartx/admin/login.php');
    exit;
}

// Fetch statistics
$stats = [];

// Total products
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$stats['products'] = $stmt->fetch()['count'];

// Total orders
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
$stats['orders'] = $stmt->fetch()['count'];

// Total users (unique emails from orders)
$stmt = $pdo->query("SELECT COUNT(DISTINCT user_email) as count FROM orders");
$stats['users'] = $stmt->fetch()['count'];

// Total messages
$stmt = $pdo->query("SELECT COUNT(*) as count FROM contacts");
$stats['messages'] = $stmt->fetch()['count'];

// Total revenue
$stmt = $pdo->query("SELECT SUM(total) as total FROM orders");
$revenue_result = $stmt->fetch();
$stats['revenue'] = $revenue_result['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CartX Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/cartx/assets/css/admin.css">
</head>
<body>

<div class="admin-container">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <h1>CARTX</h1>
        <ul class="admin-nav">
            <li><a href="/cartx/admin/index.php" class="active">Dashboard</a></li>
            <li><a href="/cartx/admin/products.php">Products</a></li>
            <li><a href="/cartx/admin/orders.php">Orders</a></li>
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
            <h1>Dashboard</h1>
            <div class="admin-user">
                <span class="admin-user-name">Welcome, <?php echo htmlspecialchars($_SESSION['admin']['name']); ?></span>
            </div>
        </div>

        <div class="admin-content">
            <!-- STATS CARDS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-label">Total Products</div>
                    <div class="stat-value"><?php echo $stats['products']; ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🛒</div>
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value"><?php echo $stats['orders']; ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-label">Total Customers</div>
                    <div class="stat-value"><?php echo $stats['users']; ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💬</div>
                    <div class="stat-label">Total Messages</div>
                    <div class="stat-value"><?php echo $stats['messages']; ?></div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-label">Total Revenue</div>
                    <div class="stat-value">$<?php echo number_format($stats['revenue'], 2); ?></div>
                </div>
            </div>

            <!-- RECENT ORDERS -->
            <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem;">Recent Orders</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->prepare("
                            SELECT * FROM orders 
                            ORDER BY id DESC 
                            LIMIT 5
                        ");
                        $stmt->execute();
                        $recent_orders = $stmt->fetchAll();
                        
                        if (!empty($recent_orders)):
                            foreach ($recent_orders as $order):
                        ?>
                                <tr>
                                    <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($order['user_email']); ?></td>
                                    <td>$<?php echo number_format($order['total'], 2); ?></td>
                                    <td>
                                        <span style="text-transform: uppercase; background: #ffc107; padding: 0.25rem 0.75rem; font-size: 0.8rem; font-weight: 600;">
                                            <?php echo htmlspecialchars($order['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="/cartx/admin/order_items.php?order_id=<?php echo $order['id']; ?>" class="btn btn-primary btn-small">View</a>
                                    </td>
                                </tr>
                        <?php
                            endforeach;
                        else:
                        ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: #999;">No orders yet</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div style="text-align: right; margin-top: 1rem;">
                <a href="/cartx/admin/orders.php" class="btn btn-primary">View All Orders</a>
            </div>
        </div>
    </main>
</div>

</body>
</html>
