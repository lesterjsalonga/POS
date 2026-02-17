<?php
/**
 * QR Code Scan API Endpoint
 * Receives QR code value and returns product information
 */

require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (empty($input['qr_code'])) {
    sendJsonResponse(['success' => false, 'message' => 'QR code value is required'], 400);
}

$qr_code = $input['qr_code'];

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Find product by QR code
    $query = "SELECT * FROM products WHERE qr_code_value = :qr_code LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':qr_code', $qr_code);
    $stmt->execute();
    
    $product = $stmt->fetch();
    
    if ($product) {
        // Check if product has stock
        if ($product['stock_quantity'] <= 0) {
            sendJsonResponse([
                'success' => false, 
                'message' => 'Product is out of stock',
                'product' => $product
            ], 400);
        }
        
        sendJsonResponse([
            'success' => true,
            'message' => 'Product found',
            'product' => $product
        ]);
    } else {
        sendJsonResponse([
            'success' => false, 
            'message' => 'Product not found with QR code: ' . $qr_code
        ], 404);
    }
    
} catch (Exception $e) {
    sendJsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}
?>
