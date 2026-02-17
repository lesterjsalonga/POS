<?php
/**
 * Products API Endpoint
 * Handles CRUD operations for products
 */

require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

try {
    $database = new Database();
    $db = $database->getConnection();
    
    switch ($method) {
        case 'GET':
            handleGet($db);
            break;
            
        case 'POST':
            requireAdmin(); // Only admins can create products
            handlePost($db);
            break;
            
        case 'PUT':
            requireAdmin(); // Only admins can update products
            handlePut($db);
            break;
            
        case 'DELETE':
            requireAdmin(); // Only admins can delete products
            handleDelete($db);
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
    }
    
} catch (Exception $e) {
    sendJsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}

/**
 * Get all products or single product by ID
 */
function handleGet($db) {
    if (isset($_GET['id'])) {
        // Get single product
        $query = "SELECT * FROM products WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $_GET['id']);
        $stmt->execute();
        
        $product = $stmt->fetch();
        
        if ($product) {
            sendJsonResponse(['success' => true, 'product' => $product]);
        } else {
            sendJsonResponse(['success' => false, 'message' => 'Product not found'], 404);
        }
    } else {
        // Get all products
        $query = "SELECT * FROM products ORDER BY name ASC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $products = $stmt->fetchAll();
        
        sendJsonResponse(['success' => true, 'products' => $products]);
    }
}

/**
 * Create new product
 */
function handlePost($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['product_code', 'name', 'price', 'stock_quantity', 'qr_code_value'];
    foreach ($required as $field) {
        if (!isset($input[$field]) || $input[$field] === '') {
            sendJsonResponse(['success' => false, 'message' => "Field {$field} is required"], 400);
        }
    }
    
    $query = "INSERT INTO products (product_code, name, description, price, stock_quantity, qr_code_value) 
              VALUES (:product_code, :name, :description, :price, :stock_quantity, :qr_code_value)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':product_code', $input['product_code']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->bindParam(':price', $input['price']);
    $stmt->bindParam(':stock_quantity', $input['stock_quantity']);
    $stmt->bindParam(':qr_code_value', $input['qr_code_value']);
    
    if ($stmt->execute()) {
        sendJsonResponse([
            'success' => true, 
            'message' => 'Product created successfully',
            'product_id' => $db->lastInsertId()
        ], 201);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to create product'], 500);
    }
}

/**
 * Update existing product
 */
function handlePut($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['id'])) {
        sendJsonResponse(['success' => false, 'message' => 'Product ID is required'], 400);
    }
    
    $query = "UPDATE products SET 
              product_code = :product_code,
              name = :name,
              description = :description,
              price = :price,
              stock_quantity = :stock_quantity,
              qr_code_value = :qr_code_value
              WHERE id = :id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':product_code', $input['product_code']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->bindParam(':price', $input['price']);
    $stmt->bindParam(':stock_quantity', $input['stock_quantity']);
    $stmt->bindParam(':qr_code_value', $input['qr_code_value']);
    
    if ($stmt->execute()) {
        sendJsonResponse(['success' => true, 'message' => 'Product updated successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to update product'], 500);
    }
}

/**
 * Delete product
 */
function handleDelete($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['id'])) {
        sendJsonResponse(['success' => false, 'message' => 'Product ID is required'], 400);
    }
    
    $query = "DELETE FROM products WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $input['id']);
    
    if ($stmt->execute()) {
        sendJsonResponse(['success' => true, 'message' => 'Product deleted successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to delete product'], 500);
    }
}
?>
