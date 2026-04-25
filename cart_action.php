<?php
require_once 'config/db.php';
session_start();

header('Content-Type: application/json');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_REQUEST['action']) ? $_REQUEST['action'] : '');
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : (isset($_REQUEST['product_id']) ? intval($_REQUEST['product_id']) : 0);
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : (isset($_REQUEST['quantity']) ? intval($_REQUEST['quantity']) : 1);

// Handle JSON input
$json_input = file_get_contents('php://input');
if (!empty($json_input)) {
    $input = json_decode($json_input, true);
    $action = $input['action'] ?? $action;
    $product_id = $input['product_id'] ?? $product_id;
    $quantity = $input['quantity'] ?? $quantity;
}

$response = [
    'success' => false,
    'cart_count' => 0,
    'message' => ''
];

switch ($action) {
    case 'add':
        if ($product_id > 0) {
            // Fetch product from DB
            $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            if ($product) {
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$product_id] = [
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'quantity' => $quantity,
                        'image' => $product['image']
                    ];
                }
                
                $response['success'] = true;
                $response['message'] = 'Product added to cart';
            } else {
                $response['message'] = 'Product not found';
            }
        }
        break;
    
    case 'remove':
        if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            $response['success'] = true;
            $response['message'] = 'Product removed from cart';
        }
        break;
    
    case 'update':
        if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            }
            $response['success'] = true;
            $response['message'] = 'Cart updated';
        }
        break;
    
    case 'clear':
        $_SESSION['cart'] = [];
        $response['success'] = true;
        $response['message'] = 'Cart cleared';
        break;
    
    default:
        $response['message'] = 'Invalid action';
}

// Calculate cart count
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
}
$response['cart_count'] = $cart_count;

echo json_encode($response);
exit;
?>
