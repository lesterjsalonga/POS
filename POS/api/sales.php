<?php
/**
 * Sales API Endpoint
 * Fetch sales records and reports
 */

require_once '../config/config.php';
require_once '../config/database.php';

header('Content-Type: application/json');

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Require authentication
requireLogin();

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (isset($_GET['id'])) {
        // Get single sale with items
        getSaleDetails($db, $_GET['id']);
    } else {
        // Get sales list with optional date filter
        getSalesList($db);
    }
    
} catch (Exception $e) {
    sendJsonResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}

/**
 * Get list of sales with optional date filtering
 */
function getSalesList($db) {
    $where = "";
    $params = [];
    
    // Date filtering
    if (isset($_GET['start_date'])) {
        $where .= " WHERE DATE(sale_date) >= :start_date";
        $params[':start_date'] = $_GET['start_date'];
    }
    
    if (isset($_GET['end_date'])) {
        $where .= empty($where) ? " WHERE" : " AND";
        $where .= " DATE(sale_date) <= :end_date";
        $params[':end_date'] = $_GET['end_date'];
    }
    
    $query = "SELECT s.*, u.full_name as cashier_name 
              FROM sales s 
              LEFT JOIN users u ON s.user_id = u.id" . 
              $where . 
              " ORDER BY sale_date DESC";
    
    $stmt = $db->prepare($query);
    
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->execute();
    $sales = $stmt->fetchAll();
    
    // Calculate totals
    $total_sales = 0;
    foreach ($sales as $sale) {
        $total_sales += $sale['total_amount'];
    }
    
    sendJsonResponse([
        'success' => true,
        'sales' => $sales,
        'count' => count($sales),
        'total_revenue' => number_format($total_sales, 2, '.', '')
    ]);
}

/**
 * Get single sale details with items
 */
function getSaleDetails($db, $sale_id) {
    // Get sale info
    $query = "SELECT s.*, u.full_name as cashier_name 
              FROM sales s 
              LEFT JOIN users u ON s.user_id = u.id 
              WHERE s.id = :id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $sale_id);
    $stmt->execute();
    
    $sale = $stmt->fetch();
    
    if (!$sale) {
        sendJsonResponse(['success' => false, 'message' => 'Sale not found'], 404);
    }
    
    // Get sale items
    $item_query = "SELECT * FROM sale_items WHERE sale_id = :sale_id";
    $item_stmt = $db->prepare($item_query);
    $item_stmt->bindParam(':sale_id', $sale_id);
    $item_stmt->execute();
    
    $items = $item_stmt->fetchAll();
    
    $sale['items'] = $items;
    
    sendJsonResponse([
        'success' => true,
        'sale' => $sale
    ]);
}
?>
