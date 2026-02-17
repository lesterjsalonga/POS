<?php
require_once '../config/config.php';
requireAdmin(); // Only admins can access dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="bi bi-shop"></i> POS Admin</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                </span>
                <button class="btn btn-outline-light btn-sm" onclick="logout()">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <ul class="nav nav-tabs" id="mainTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#products-tab">
                    <i class="bi bi-box-seam"></i> Products
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reports-tab">
                    <i class="bi bi-graph-up"></i> Sales Reports
                </button>
            </li>
        </ul>

        <div class="tab-content mt-3">
            <!-- Products Tab -->
            <div class="tab-pane fade show active" id="products-tab">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Product Management</h5>
                        <button class="btn btn-primary" onclick="showAddProductModal()">
                            <i class="bi bi-plus-circle"></i> Add Product
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="productsTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Product Code</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>QR Code</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reports Tab -->
            <div class="tab-pane fade" id="reports-tab">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Sales Reports</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label>Start Date</label>
                                <input type="date" class="form-control" id="startDate">
                            </div>
                            <div class="col-md-4">
                                <label>End Date</label>
                                <input type="date" class="form-control" id="endDate">
                            </div>
                            <div class="col-md-4">
                                <label>&nbsp;</label>
                                <button class="btn btn-primary w-100" onclick="loadSalesReport()">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <strong>Total Sales:</strong> <span id="totalSales">$0.00</span>
                            <span class="ms-3"><strong>Transactions:</strong> <span id="transactionCount">0</span></span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped" id="salesTable">
                                <thead>
                                    <tr>
                                        <th>Sale #</th>
                                        <th>Date</th>
                                        <th>Cashier</th>
                                        <th>Total</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div class="modal fade" id="productModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalTitle">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="productForm">
                        <input type="hidden" id="productId">
                        
                        <div class="mb-3">
                            <label class="form-label">Product Code</label>
                            <input type="text" class="form-control" id="productCode" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" id="productName" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="productDescription" rows="2"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price ($)</label>
                                <input type="number" step="0.01" class="form-control" id="productPrice" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" class="form-control" id="productStock" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">QR Code Value</label>
                            <input type="text" class="form-control" id="qrCodeValue" required>
                            <small class="text-muted">Unique identifier for QR code scanning</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveProduct()">Save Product</button>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Code Modal -->
    <div class="modal fade" id="qrModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">QR Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="qrCodeContainer"></div>
                    <p class="mt-2 mb-0"><strong id="qrProductName"></strong></p>
                    <small class="text-muted" id="qrCodeText"></small>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '<?php echo API_URL; ?>';
        const BASE_URL = '<?php echo BASE_URL; ?>';
        let productModal, qrModal;

        document.addEventListener('DOMContentLoaded', function() {
            productModal = new bootstrap.Modal(document.getElementById('productModal'));
            qrModal = new bootstrap.Modal(document.getElementById('qrModal'));
            
            loadProducts();
            
            // Set today's date for reports
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('endDate').value = today;
        });

        // Load all products
        async function loadProducts() {
            try {
                const response = await fetch(API_URL + '/products.php');
                const data = await response.json();
                
                if (data.success) {
                    displayProducts(data.products);
                }
            } catch (error) {
                console.error('Error loading products:', error);
            }
        }

        // Display products in table
        function displayProducts(products) {
            const tbody = document.querySelector('#productsTable tbody');
            tbody.innerHTML = '';
            
            products.forEach(product => {
                const row = `
                    <tr>
                        <td>${product.id}</td>
                        <td>${product.product_code}</td>
                        <td>${product.name}</td>
                        <td>$${parseFloat(product.price).toFixed(2)}</td>
                        <td><span class="badge bg-${product.stock_quantity > 10 ? 'success' : 'warning'}">${product.stock_quantity}</span></td>
                        <td><code>${product.qr_code_value}</code></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick='showQRCode(${JSON.stringify(product)})'>
                                <i class="bi bi-qr-code"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" onclick='editProduct(${JSON.stringify(product)})'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteProduct(${product.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // Show add product modal
        function showAddProductModal() {
            document.getElementById('productModalTitle').textContent = 'Add Product';
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            productModal.show();
        }

        // Edit product
        function editProduct(product) {
            document.getElementById('productModalTitle').textContent = 'Edit Product';
            document.getElementById('productId').value = product.id;
            document.getElementById('productCode').value = product.product_code;
            document.getElementById('productName').value = product.name;
            document.getElementById('productDescription').value = product.description || '';
            document.getElementById('productPrice').value = product.price;
            document.getElementById('productStock').value = product.stock_quantity;
            document.getElementById('qrCodeValue').value = product.qr_code_value;
            productModal.show();
        }

        // Save product (create or update)
        async function saveProduct() {
            const id = document.getElementById('productId').value;
            const productData = {
                product_code: document.getElementById('productCode').value,
                name: document.getElementById('productName').value,
                description: document.getElementById('productDescription').value,
                price: document.getElementById('productPrice').value,
                stock_quantity: document.getElementById('productStock').value,
                qr_code_value: document.getElementById('qrCodeValue').value
            };

            if (id) {
                productData.id = id;
            }

            const method = id ? 'PUT' : 'POST';

            try {
                const response = await fetch(API_URL + '/products.php', {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(productData)
                });

                const data = await response.json();

                if (data.success) {
                    alert(data.message);
                    productModal.hide();
                    loadProducts();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Failed to save product');
            }
        }

        // Delete product
        async function deleteProduct(id) {
            if (!confirm('Are you sure you want to delete this product?')) return;

            try {
                const response = await fetch(API_URL + '/products.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });

                const data = await response.json();

                if (data.success) {
                    alert(data.message);
                    loadProducts();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Failed to delete product');
            }
        }

        // Show QR Code
        function showQRCode(product) {
            document.getElementById('qrCodeContainer').innerHTML = '';
            document.getElementById('qrProductName').textContent = product.name;
            document.getElementById('qrCodeText').textContent = product.qr_code_value;
            
            new QRCode(document.getElementById('qrCodeContainer'), {
                text: product.qr_code_value,
                width: 200,
                height: 200
            });
            
            qrModal.show();
        }

        // Load sales report
        async function loadSalesReport() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            let url = API_URL + '/sales.php';
            const params = [];
            
            if (startDate) params.push('start_date=' + startDate);
            if (endDate) params.push('end_date=' + endDate);
            
            if (params.length > 0) {
                url += '?' + params.join('&');
            }
            
            try {
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    displaySalesReport(data);
                }
            } catch (error) {
                console.error('Error loading sales:', error);
            }
        }

        // Display sales report
        function displaySalesReport(data) {
            document.getElementById('totalSales').textContent = '$' + data.total_revenue;
            document.getElementById('transactionCount').textContent = data.count;
            
            const tbody = document.querySelector('#salesTable tbody');
            tbody.innerHTML = '';
            
            data.sales.forEach(sale => {
                const row = `
                    <tr>
                        <td>${sale.sale_number}</td>
                        <td>${new Date(sale.sale_date).toLocaleString()}</td>
                        <td>${sale.cashier_name}</td>
                        <td>$${parseFloat(sale.total_amount).toFixed(2)}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="viewReceipt(${sale.id})">
                                <i class="bi bi-receipt"></i> View
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // View receipt
        function viewReceipt(saleId) {
            window.open(BASE_URL + '/views/receipt.php?id=' + saleId, '_blank');
        }

        // Logout
        async function logout() {
            await fetch(API_URL + '/logout.php', { method: 'POST' });
            window.location.href = BASE_URL + '/views/login.php';
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
