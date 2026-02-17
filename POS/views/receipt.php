<?php
require_once '../config/config.php';
require_once '../config/database.php';

// Get sale ID from query parameter
$sale_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$sale_id) {
    die('Sale ID is required');
}

// Fetch sale details
try {
    $database = new Database();
    $db = $database->getConnection();
    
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
        die('Sale not found');
    }
    
    // Get sale items
    $item_query = "SELECT * FROM sale_items WHERE sale_id = :sale_id";
    $item_stmt = $db->prepare($item_query);
    $item_stmt->bindParam(':sale_id', $sale_id);
    $item_stmt->execute();
    
    $items = $item_stmt->fetchAll();
    
} catch (Exception $e) {
    die('Error loading sale: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?php echo $sale['sale_number']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
        
        .receipt {
            max-width: 400px;
            margin: 0 auto;
            font-family: 'Courier New', monospace;
        }
        
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .receipt-footer {
            text-align: center;
            border-top: 2px dashed #000;
            padding-top: 10px;
            margin-top: 15px;
        }
        
        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .total-section {
            border-top: 1px solid #000;
            margin-top: 10px;
            padding-top: 10px;
        }
    </style>
</head>
<body class="bg-light py-4">
    <div class="container">
        <div class="receipt bg-white p-4 shadow">
            <!-- Header -->
            <div class="receipt-header">
                <h3 class="mb-1">POS SYSTEM</h3>
                <p class="mb-0">Local Network POS</p>
                <small>Thank You For Your Purchase</small>
            </div>

            <!-- Sale Info -->
            <div class="mb-3">
                <div><strong>Sale #:</strong> <?php echo $sale['sale_number']; ?></div>
                <div><strong>Date:</strong> <?php echo date('M d, Y h:i A', strtotime($sale['sale_date'])); ?></div>
                <div><strong>Cashier:</strong> <?php echo $sale['cashier_name']; ?></div>
            </div>

            <div style="border-bottom: 1px dashed #000; margin: 10px 0;"></div>

            <!-- Items -->
            <div class="mb-3">
                <?php foreach ($items as $item): ?>
                <div class="item-row">
                    <div>
                        <div><strong><?php echo $item['product_name']; ?></strong></div>
                        <div><small><?php echo $item['quantity']; ?> x $<?php echo number_format($item['price'], 2); ?></small></div>
                    </div>
                    <div>
                        <strong>$<?php echo number_format($item['subtotal'], 2); ?></strong>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Totals -->
            <div class="total-section">
                <div class="item-row">
                    <strong>SUBTOTAL:</strong>
                    <strong>$<?php echo number_format($sale['total_amount'], 2); ?></strong>
                </div>
                <div class="item-row">
                    <strong>TOTAL:</strong>
                    <strong style="font-size: 1.2em;">$<?php echo number_format($sale['total_amount'], 2); ?></strong>
                </div>
                <div class="item-row">
                    <span>Amount Paid:</span>
                    <span>$<?php echo number_format($sale['amount_paid'], 2); ?></span>
                </div>
                <div class="item-row">
                    <span>Change:</span>
                    <span>$<?php echo number_format($sale['change_amount'], 2); ?></span>
                </div>
            </div>

            <!-- Footer -->
            <div class="receipt-footer">
                <p class="mb-0"><small>Please keep this receipt</small></p>
                <p class="mb-0"><small>for your records</small></p>
            </div>
        </div>

        <!-- Print Button -->
        <div class="text-center mt-3 no-print">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer"></i> Print Receipt
            </button>
            <button class="btn btn-secondary" onclick="window.close()">
                Close
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
