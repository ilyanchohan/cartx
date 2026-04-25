<?php
require_once '../config/db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: /cartx/admin/login.php');
    exit;
}

$success_message = '';
$error_message = '';

// Handle admin deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $admin_id = intval($_POST['admin_id']);
    
    // Prevent deleting self
    if ($admin_id === $_SESSION['admin']['id']) {
        $error_message = 'You cannot delete your own account.';
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
            $stmt->execute([$admin_id]);
            $success_message = 'Admin deleted successfully.';
        } catch (Exception $e) {
            $error_message = 'Error deleting admin.';
        }
    }
}

// Handle new admin addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_admin'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    if (empty($name) || empty($email) || empty($password)) {
        $error_message = 'Please fill in all fields.';
    } else {
        try {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_password]);
            $success_message = 'Admin added successfully.';
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate') !== false) {
                $error_message = 'This email is already registered.';
            } else {
                $error_message = 'Error adding admin.';
            }
        }
    }
}

// Fetch all admins
$stmt = $pdo->query("SELECT id, name, email FROM admins ORDER BY id DESC");
$admins = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admins - CartX Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/cartx/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
</head>
<body>

<div class="admin-container">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <h1>CARTX</h1>
        <ul class="admin-nav">
            <li><a href="/cartx/admin/index.php">Dashboard</a></li>
            <li><a href="/cartx/admin/products.php">Products</a></li>
            <li><a href="/cartx/admin/orders.php">Orders</a></li>
            <li><a href="/cartx/admin/users.php">Users</a></li>
            <li><a href="/cartx/admin/admins.php" class="active">Admins</a></li>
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
            <h1>Admin Users</h1>
            <button class="btn btn-primary" onclick="openAddAdminModal()">+ Add Admin</button>
        </div>

        <div class="admin-content">
            <?php if ($success_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <div class="table-container">
                <table id="adminsTable" class="display">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td><?php echo $admin['id']; ?></td>
                                <td><?php echo htmlspecialchars($admin['name']); ?></td>
                                <td><?php echo htmlspecialchars($admin['email']); ?></td>
                                <td>
                                    <?php if ($admin['id'] !== $_SESSION['admin']['id']): ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this admin?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-small">Delete</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #999;">Current User</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- ADD ADMIN MODAL -->
<div id="adminModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Admin</h2>
            <button class="modal-close" onclick="closeAdminModal()">×</button>
        </div>
        
        <form method="POST">
            <input type="hidden" name="add_admin" value="1">
            
            <div class="form-group">
                <label for="admin_name">Full Name *</label>
                <input type="text" id="admin_name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="admin_email">Email *</label>
                <input type="email" id="admin_email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="admin_password">Password *</label>
                <input type="password" id="admin_password" name="password" required minlength="8">
                <small style="color: #999;">Minimum 8 characters</small>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Add Admin</button>
                <button type="button" class="btn btn-primary" onclick="closeAdminModal()" style="flex: 1; background-color: #999;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#adminsTable').DataTable({
        responsive: true,
        pageLength: 10
    });
});

function openAddAdminModal() {
    document.getElementById('admin_name').value = '';
    document.getElementById('admin_email').value = '';
    document.getElementById('admin_password').value = '';
    document.getElementById('adminModal').classList.add('show');
}

function closeAdminModal() {
    document.getElementById('adminModal').classList.remove('show');
}

document.getElementById('adminModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAdminModal();
    }
});
</script>

</body>
</html>
