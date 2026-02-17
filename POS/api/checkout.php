<?php
/**
 * Checkout API Endpoint
 * Process transaction and save to database
 */

require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Check if user is logged in
if (!isLoggedIn()) {
    sendJsonResponse(['success' => false, 'message' => 'User not authenticated'], 401);
}

// Get input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['amount_paid']) || $input['amount_paid'] <= 0) {
    sendJsonResponse(['success' => false, 'message' => 'Invalid payment amount'], 400);
}

// Check cart
if (empty($_SESSION['cart'])) {
    sendJsonResponse(['success' => false, 'message' => 'Cart is empty'], 400);
}

$amount_paid = (float)$input['amount_paid'];
$cart = $_SESSION['cart'];

// Calculate total
$total_amount = 0;
foreach ($cart as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// Check if payment is sufficient
if ($amount_paid < $total_amount) {
    sendJsonResponse(['success' => false, 'message' => 'Insufficient payment'], 400);
}

$change = $amount_paid - $total_amount;

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Start transaction
    $db->beginTransaction();
    
    // Generate sale number
    $sale_number = generateSaleNumber();
    
    // Insert sale record
    $query = "INSERT INTO sales (sale_number, user_id, total_amount, amount_paid, change_amount) 
              VALUES (:sale_number, :user_id, :total_amount, :amount_paid, :change_amount)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':sale_number', $sale_number);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->bindParam(':total_amount', $total_amount);
    $stmt->bindParam(':amount_paid', $amount_paid);
    $stmt->bindParam(':change_amount', $change);
    $stmt->execute();
    
    $sale_id = $db->lastInsertId();
    
    // Insert sale items and update stock
    $item_query = "INSERT INTO sale_items (sale_id, product_id, product_name, price, quantity, subtotal) 
                   VALUES (:sale_id, :product_id, :product_name, :price, :quantity, :subtotal)";
    
    $stock_query = "UPDATE products SET stock_quantity = stock_quantity - :quantity WHERE id = :product_id";
    
    $item_stmt = $db->prepare($item_query);
    $stock_stmt = $db->prepare($stock_query);
    
    foreach ($cart as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        
        // Insert sale item
        $item_stmt->bindParam(':sale_id', $sale_id);
        $item_stmt->bindParam(':product_id', $item['product_id']);
        $item_stmt->bindParam(':product_name', $item['name']);
        $item_stmt->bindParam(':price', $item['price']);
        $item_stmt->bindParam(':quantity', $item['quantity']);
        $item_stmt->bindParam(':subtotal', $subtotal);
        $item_stmt->execute();
        
        // Update stock
        $stock_stmt->bindParam(':quantity', $item['quantity']);
        $stock_stmt->bindParam(':product_id', $item['product_id']);
        $stock_stmt->execute();
    }
    
    // Commit transaction
    $db->commit();
    
    // Clear cart
    $_SESSION['cart'] = [];
    
    sendJsonResponse([
        'success' => true,
        'message' => 'Transaction completed successfully',
        'sale_id' => $sale_id,
        'sale_number' => $sale_number,
        'total_amount' => number_format($total_amount, 2, '.', ''),
        'amount_paid' => number_format($amount_paid, 2, '.', ''),
        'change' => number_format($change, 2, '.', '')
    ], 201);
    
} catch (Exception $e) {
    // Rollback on error
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    
    sendJsonResponse(['success' => false, 'message' => 'Checkout failed: ' . $e->getMessage()], 500);
}
?>
