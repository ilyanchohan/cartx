<?php
/**
 * CartX Utility Functions
 * 
 * Helper functions for common operations
 * Include this file: require_once 'includes/functions.php';
 */

/**
 * Format currency for display
 * 
 * @param float $amount
 * @return string Formatted price
 */
function format_price($amount) {
    return '$' . number_format((float)$amount, 2);
}

/**
 * Get cart count
 * 
 * @return int Total items in cart
 */
function get_cart_count() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

/**
 * Get cart total
 * 
 * @return float Cart total amount
 */
function get_cart_total() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

/**
 * Sanitize input
 * 
 * @param string $input
 * @return string Sanitized input
 */
function sanitize_input($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 * 
 * @param string $email
 * @return bool
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Redirect to URL
 * 
 * @param string $url
 * @param int $status HTTP status code
 */
function redirect($url, $status = 302) {
    header("Location: $url", true, $status);
    exit;
}

/**
 * Check if user is admin
 * 
 * @return bool
 */
function is_admin() {
    session_start();
    return isset($_SESSION['admin']);
}

/**
 * Get current admin
 * 
 * @return array|null Admin info or null
 */
function get_current_admin() {
    session_start();
    return $_SESSION['admin'] ?? null;
}

/**
 * Format date for display
 * 
 * @param string $date
 * @param string $format
 * @return string
 */
function format_date($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Get time ago string
 * 
 * @param string $datetime
 * @return string
 */
function time_ago($datetime) {
    $now = new DateTime();
    $then = new DateTime($datetime);
    $diff = $now->diff($then);
    
    if ($diff->d > 0) {
        return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    } elseif ($diff->h > 0) {
        return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    } elseif ($diff->i > 0) {
        return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
    } else {
        return 'Just now';
    }
}

/**
 * Generate random string
 * 
 * @param int $length
 * @return string
 */
function generate_random_string($length = 10) {
    return substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, $length);
}

/**
 * Convert array to CSV
 * 
 * @param array $array
 * @return string CSV formatted string
 */
function array_to_csv($array) {
    $csv = '';
    foreach ($array as $value) {
        $csv .= '"' . str_replace('"', '""', $value) . '",';
    }
    return rtrim($csv, ',');
}

/**
 * Log error to file
 * 
 * @param string $message
 * @param string $level
 */
function log_error($message, $level = 'ERROR') {
    $log_file = __DIR__ . '/../error.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] [$level] $message" . PHP_EOL;
    error_log($log_message, 3, $log_file);
}

/**
 * Check if request is AJAX
 * 
 * @return bool
 */
function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Get JSON response
 * 
 * @param bool $success
 * @param string $message
 * @param array $data
 */
function json_response($success, $message = '', $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

/**
 * Check if product in stock
 * 
 * @param int $product_id
 * @param PDO $pdo
 * @return bool
 */
function is_in_stock($product_id, $pdo) {
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    return $product && $product['stock'] > 0;
}

/**
 * Get product by ID
 * 
 * @param int $product_id
 * @param PDO $pdo
 * @return array|null
 */
function get_product($product_id, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    return $stmt->fetch();
}

/**
 * Create thumbnail image
 * 
 * @param string $source_path
 * @param string $dest_path
 * @param int $width
 * @param int $height
 * @return bool
 */
function create_thumbnail($source_path, $dest_path, $width = 200, $height = 200) {
    if (!file_exists($source_path)) {
        return false;
    }
    
    $image = null;
    $type = mime_content_type($source_path);
    
    switch ($type) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($source_path);
            break;
        case 'image/png':
            $image = imagecreatefrompng($source_path);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($source_path);
            break;
        default:
            return false;
    }
    
    if (!$image) return false;
    
    $original_width = imagesx($image);
    $original_height = imagesy($image);
    
    $ratio = min($width / $original_width, $height / $original_height);
    $new_width = $original_width * $ratio;
    $new_height = $original_height * $ratio;
    
    $thumbnail = imagecreatetruecolor($width, $height);
    $white = imagecolorallocate($thumbnail, 255, 255, 255);
    imagefill($thumbnail, 0, 0, $white);
    
    $x = ($width - $new_width) / 2;
    $y = ($height - $new_height) / 2;
    
    imagecopyresampled($thumbnail, $image, $x, $y, 0, 0, $new_width, $new_height, $original_width, $original_height);
    
    imagejpeg($thumbnail, $dest_path, 90);
    imagedestroy($image);
    imagedestroy($thumbnail);
    
    return true;
}

/**
 * Get page title
 * 
 * @return string
 */
function get_page_title() {
    global $page_title;
    return $page_title ?? 'CartX - Premium Sneaker Store';
}

/**
 * Escape output for HTML
 * 
 * @param string $text
 * @return string
 */
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Get base URL
 * 
 * @return string
 */
function base_url() {
    $protocol = isset($_SERVER['HTTPS']) ? 'https://' : 'http://';
    return $protocol . $_SERVER['HTTP_HOST'] . '/cartx/';
}

/**
 * Paginate array
 * 
 * @param array $array
 * @param int $page
 * @param int $per_page
 * @return array
 */
function paginate_array($array, $page = 1, $per_page = 10) {
    $total = count($array);
    $pages = ceil($total / $per_page);
    $page = max(1, min($page, $pages));
    $start = ($page - 1) * $per_page;
    
    return [
        'data' => array_slice($array, $start, $per_page),
        'page' => $page,
        'per_page' => $per_page,
        'total' => $total,
        'pages' => $pages
    ];
}

/**
 * Render pagination links
 * 
 * @param int $current_page
 * @param int $total_pages
 * @param string $base_url
 * @return string HTML
 */
function render_pagination($current_page, $total_pages, $base_url) {
    $html = '<div class="pagination">';
    
    if ($current_page > 1) {
        $html .= '<a href="' . $base_url . '?page=1">First</a>';
        $html .= '<a href="' . $base_url . '?page=' . ($current_page - 1) . '">Prev</a>';
    }
    
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i === $current_page) {
            $html .= '<span class="current">' . $i . '</span>';
        } else {
            $html .= '<a href="' . $base_url . '?page=' . $i . '">' . $i . '</a>';
        }
    }
    
    if ($current_page < $total_pages) {
        $html .= '<a href="' . $base_url . '?page=' . ($current_page + 1) . '">Next</a>';
        $html .= '<a href="' . $base_url . '?page=' . $total_pages . '">Last</a>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Clean filename for upload
 * 
 * @param string $filename
 * @return string
 */
function clean_filename($filename) {
    $filename = basename($filename);
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
    $filename = preg_replace('/_+/', '_', $filename);
    return $filename;
}

/**
 * Verify CSRF token
 * 
 * @param string $token
 * @return bool
 */
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generate CSRF token
 * 
 * @return string
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get CSRF token field (for forms)
 * 
 * @return string HTML
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generate_csrf_token()) . '">';
}

?>
