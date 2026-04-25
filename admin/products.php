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

// Handle product deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $product_id = intval($_POST['product_id']);
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $success_message = 'Product deleted successfully.';
    } catch (Exception $e) {
        $error_message = 'Error deleting product.';
    }
}

// Handle product addition/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_product'])) {
    $product_id = isset($_POST['product_id']) && !empty($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = $_POST['image'] ?? 'placeholder.jpg';
    
    // Handle file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['size'] > 0) {
        $file = $_FILES['image_file'];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (in_array($file_ext, $allowed_ext)) {
            $new_filename = 'product_' . time() . '.' . $file_ext;
            $upload_path = '../assets/images/' . $new_filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $image = $new_filename;
            } else {
                $error_message = 'Error uploading image.';
            }
        } else {
            $error_message = 'Invalid image format. Allowed: jpg, png, gif.';
        }
    }
    
    if (empty($error_message)) {
        try {
            if ($product_id > 0) {
                // Update existing product
                $stmt = $pdo->prepare("
                    UPDATE products 
                    SET name = ?, description = ?, price = ?, stock = ?, image = ?
                    WHERE id = ?
                ");
                $stmt->execute([$name, $description, $price, $stock, $image, $product_id]);
                $success_message = 'Product updated successfully.';
            } else {
                // Add new product
                $stmt = $pdo->prepare("
                    INSERT INTO products (name, description, price, stock, image)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $description, $price, $stock, $image]);
                $success_message = 'Product added successfully.';
            }
        } catch (Exception $e) {
            $error_message = 'Error saving product: ' . $e->getMessage();
        }
    }
}

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - CartX Admin</title>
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
            <li><a href="/cartx/admin/products.php" class="active">Products</a></li>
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
            <h1>Products</h1>
            <button class="btn btn-primary" onclick="openAddProductModal()">+ Add Product</button>
        </div>

        <div class="admin-content">
            <?php if ($success_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <div class="table-container">
                <table id="productsTable" class="display">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <img src="/cartx/assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 2px;">
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . '...'; ?></td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-primary btn-small" onclick="editProduct(<?php echo $product['id']; ?>)">Edit</button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-small">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- ADD/EDIT PRODUCT MODAL -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Add New Product</h2>
            <button class="modal-close" onclick="closeProductModal()">×</button>
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" id="product_id" name="product_id" value="">
            <input type="hidden" name="save_product" value="1">
            
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Price *</label>
                <input type="number" id="price" name="price" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stock Quantity *</label>
                <input type="number" id="stock" name="stock" required>
            </div>
            
            <div class="form-group">
                <label for="image_file">Product Image</label>
                <input type="file" id="image_file" name="image_file" accept="image/*">
                <small style="color: #999;">Leave empty to keep current image</small>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Save Product</button>
                <button type="button" class="btn btn-primary" onclick="closeProductModal()" style="flex: 1; background-color: #999;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#productsTable').DataTable({
        responsive: true,
        pageLength: 10
    });
});

function openAddProductModal() {
    document.getElementById('product_id').value = '';
    document.getElementById('modalTitle').textContent = 'Add New Product';
    document.getElementById('name').value = '';
    document.getElementById('description').value = '';
    document.getElementById('price').value = '';
    document.getElementById('stock').value = '';
    document.getElementById('image_file').value = '';
    document.getElementById('productModal').classList.add('show');
}

function closeProductModal() {
    document.getElementById('productModal').classList.remove('show');
}

function editProduct(productId) {
    // Find the product data from the table and populate the form
    const row = event.target.closest('tr');
    const cells = row.querySelectorAll('td');
    
    document.getElementById('product_id').value = productId;
    document.getElementById('modalTitle').textContent = 'Edit Product';
    document.getElementById('name').value = cells[2].textContent;
    document.getElementById('description').value = cells[3].textContent.replace('...', '');
    document.getElementById('price').value = cells[4].textContent.replace('$', '');
    document.getElementById('stock').value = cells[5].textContent;
    
    document.getElementById('productModal').classList.add('show');
}

// Close modal when clicking outside
document.getElementById('productModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeProductModal();
    }
});
</script>

</body>
</html>
