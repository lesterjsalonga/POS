<?php
/**
 * Shopping Cart API Endpoint
 * Manages session-based shopping cart
 */

require_once '../config/config.php';

header('Content-Type: application/json');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGet();
            break;
            
        case 'POST':
            handlePost();
            break;
            
        case 'DELETE':
            handleDelete();
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
    }
    
} catch (Exception $e) {
    sendJsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}

/**
 * Get cart contents
 */
function handleGet() {
    $cart = $_SESSION['cart'];
    $total = 0;
    
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    sendJsonResponse([
        'success' => true,
        'cart' => array_values($cart),
        'total' => number_format($total, 2, '.', ''),
        'item_count' => count($cart)
    ]);
}

/**
 * Add item to cart or update quantity
 */
function handlePost() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (empty($input['product_id']) || empty($input['name']) || !isset($input['price'])) {
        sendJsonResponse(['success' => false, 'message' => 'Product information is incomplete'], 400);
    }
    
    $product_id = $input['product_id'];
    $quantity = isset($input['quantity']) ? (int)$input['quantity'] : 1;
    
    // Check if product already in cart
    if (isset($_SESSION['cart'][$product_id])) {
        // Update quantity
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        // Add new item
        $_SESSION['cart'][$product_id] = [
            'product_id' => $product_id,
            'name' => $input['name'],
            'price' => (float)$input['price'],
            'quantity' => $quantity
        ];
    }
    
    sendJsonResponse([
        'success' => true,
        'message' => 'Item added to cart',
        'cart' => array_values($_SESSION['cart'])
    ]);
}

/**
 * Remove item from cart or clear entire cart
 */
function handleDelete() {
    if (isset($_GET['product_id'])) {
        // Remove specific item
        $product_id = $_GET['product_id'];
        
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            sendJsonResponse(['success' => true, 'message' => 'Item removed from cart']);
        } else {
            sendJsonResponse(['success' => false, 'message' => 'Item not found in cart'], 404);
        }
    } else {
        // Clear entire cart
        $_SESSION['cart'] = [];
        sendJsonResponse(['success' => true, 'message' => 'Cart cleared']);
    }
}
?>
