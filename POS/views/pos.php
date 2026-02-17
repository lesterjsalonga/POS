<?php
require_once '../config/config.php';
requireLogin(); // Require login but allow both admin and cashier
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - Point of Sale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="bi bi-cart-check"></i> POS System</a>
            <div class="navbar-nav ms-auto d-flex flex-row align-items-center">
                <span class="navbar-text me-3 text-white">
                    <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                </span>
                <?php if (isAdmin()): ?>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <?php endif; ?>
                <button class="btn btn-outline-light btn-sm" onclick="logout()">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-3">
        <div class="row">
            <!-- Left: Products & Cart -->
            <div class="col-md-7">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-box-seam"></i> Product Search</h5>
                    </div>
                    <div class="card-body">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="productSearch" placeholder="Search products...">
                            <button class="btn btn-primary" onclick="searchProducts()">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                        
                        <div class="row" id="productList"></div>
                    </div>
                </div>

                <!-- Shopping Cart -->
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-cart3"></i> Shopping Cart (<span id="cartCount">0</span> items)</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="cartItems"></tbody>
                            </table>
                        </div>
                        
                        <div id="emptyCart" class="text-center text-muted py-4">
                            <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                            <p>Cart is empty</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Payment Panel -->
            <div class="col-md-5">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-cash-coin"></i> Payment</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h2 class="text-end mb-0">Total:</h2>
                            <h1 class="text-end text-success" id="totalAmount">$0.00</h1>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Amount Paid</label>
                            <input type="number" class="form-control form-control-lg" id="amountPaid" 
                                   placeholder="0.00" step="0.01" min="0">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Change</label>
                            <input type="text" class="form-control form-control-lg text-success fw-bold" 
                                   id="changeAmount" readonly value="$0.00">
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-success btn-lg" onclick="completeTransaction()" id="checkoutBtn" disabled>
                                <i class="bi bi-check-circle"></i> Complete Transaction
                            </button>
                            <button class="btn btn-danger" onclick="clearCart()">
                                <i class="bi bi-trash"></i> Clear Cart
                            </button>
                        </div>

                        <hr>

                        <div class="d-grid">
                            <a href="scanner.php" class="btn btn-primary" target="_blank">
                                <i class="bi bi-qr-code-scan"></i> Open Tablet Scanner
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '<?php echo API_URL; ?>';
        const BASE_URL = '<?php echo BASE_URL; ?>';
        let products = [];
        let cart = [];
        let total = 0;

        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            loadCart();
            
            // Auto-calculate change
            document.getElementById('amountPaid').addEventListener('input', calculateChange);
            
            // Auto-refresh cart every 2 seconds (to sync with scanner)
            setInterval(loadCart, 2000);
        });

        // Load all products
        async function loadProducts() {
            try {
                const response = await fetch(API_URL + '/products.php');
                const data = await response.json();
                
                if (data.success) {
                    products = data.products;
                    displayProducts(products);
                }
            } catch (error) {
                console.error('Error loading products:', error);
            }
        }

        // Display products
        function displayProducts(items) {
            const container = document.getElementById('productList');
            container.innerHTML = '';
            
            items.slice(0, 8).forEach(product => {
                if (product.stock_quantity > 0) {
                    const card = `
                        <div class="col-md-3 col-6 mb-2">
                            <div class="card h-100 product-card" onclick='addToCart(${JSON.stringify(product)})' style="cursor: pointer;">
                                <div class="card-body p-2 text-center">
                                    <h6 class="card-title small mb-1">${product.name}</h6>
                                    <p class="text-success fw-bold mb-0">$${parseFloat(product.price).toFixed(2)}</p>
                                    <small class="text-muted">Stock: ${product.stock_quantity}</small>
                                </div>
                            </div>
                        </div>
                    `;
                    container.innerHTML += card;
                }
            });
        }

        // Search products
        function searchProducts() {
            const query = document.getElementById('productSearch').value.toLowerCase();
            const filtered = products.filter(p => 
                p.name.toLowerCase().includes(query) || 
                p.product_code.toLowerCase().includes(query)
            );
            displayProducts(filtered);
        }

        // Add to cart
        async function addToCart(product) {
            try {
                const response = await fetch(API_URL + '/cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        product_id: product.id,
                        name: product.name,
                        price: product.price,
                        quantity: 1
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    loadCart();
                    // Show feedback
                    showToast('Added to cart: ' + product.name);
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error adding to cart:', error);
            }
        }

        // Load cart
        async function loadCart() {
            try {
                const response = await fetch(API_URL + '/cart.php');
                const data = await response.json();
                
                if (data.success) {
                    cart = data.cart;
                    total = parseFloat(data.total);
                    displayCart();
                }
            } catch (error) {
                console.error('Error loading cart:', error);
            }
        }

        // Display cart
        function displayCart() {
            const tbody = document.getElementById('cartItems');
            const emptyMsg = document.getElementById('emptyCart');
            
            if (cart.length === 0) {
                tbody.innerHTML = '';
                emptyMsg.style.display = 'block';
                document.getElementById('cartCount').textContent = '0';
                document.getElementById('totalAmount').textContent = '$0.00';
                document.getElementById('checkoutBtn').disabled = true;
            } else {
                emptyMsg.style.display = 'none';
                tbody.innerHTML = '';
                
                cart.forEach(item => {
                    const subtotal = item.price * item.quantity;
                    const row = `
                        <tr>
                            <td>${item.name}</td>
                            <td>$${parseFloat(item.price).toFixed(2)}</td>
                            <td>
                                <input type="number" class="form-control form-control-sm" style="width: 60px;" 
                                       value="${item.quantity}" min="1" 
                                       onchange="updateQuantity(${item.product_id}, this.value)">
                            </td>
                            <td>$${subtotal.toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-danger" onclick="removeFromCart(${item.product_id})">
                                    <i class="bi bi-x"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });
                
                document.getElementById('cartCount').textContent = cart.length;
                document.getElementById('totalAmount').textContent = '$' + total.toFixed(2);
                calculateChange();
            }
        }

        // Update quantity
        function updateQuantity(productId, newQty) {
            // Remove old item
            removeFromCart(productId, true);
            
            // Add with new quantity
            const item = cart.find(i => i.product_id == productId);
            if (item && newQty > 0) {
                fetch(API_URL + '/cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        product_id: productId,
                        name: item.name,
                        price: item.price,
                        quantity: parseInt(newQty)
                    })
                }).then(() => loadCart());
            }
        }

        // Remove from cart
        async function removeFromCart(productId, silent = false) {
            try {
                const response = await fetch(API_URL + '/cart.php?product_id=' + productId, {
                    method: 'DELETE'
                });

                const data = await response.json();
                
                if (data.success) {
                    if (!silent) loadCart();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error removing from cart:', error);
            }
        }

        // Clear cart
        async function clearCart() {
            if (!confirm('Clear all items from cart?')) return;

            try {
                const response = await fetch(API_URL + '/cart.php', { method: 'DELETE' });
                const data = await response.json();
                
                if (data.success) {
                    loadCart();
                }
            } catch (error) {
                console.error('Error clearing cart:', error);
            }
        }

        // Calculate change
        function calculateChange() {
            const paid = parseFloat(document.getElementById('amountPaid').value) || 0;
            const change = paid - total;
            
            document.getElementById('changeAmount').value = '$' + (change >= 0 ? change.toFixed(2) : '0.00');
            document.getElementById('checkoutBtn').disabled = (paid < total || cart.length === 0);
        }

        // Complete transaction
        async function completeTransaction() {
            const amountPaid = parseFloat(document.getElementById('amountPaid').value);
            
            if (amountPaid < total) {
                alert('Insufficient payment!');
                return;
            }

            try {
                const response = await fetch(API_URL + '/checkout.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ amount_paid: amountPaid })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert('Transaction completed!\n\nChange: $' + data.change);
                    
                    // Open receipt
                    window.open(BASE_URL + '/views/receipt.php?id=' + data.sale_id, '_blank');
                    
                    // Reset
                    document.getElementById('amountPaid').value = '';
                    loadCart();
                    loadProducts(); // Refresh stock
                } else {
                    alert('Checkout failed: ' + data.message);
                }
            } catch (error) {
                alert('Transaction failed. Please try again.');
                console.error('Checkout error:', error);
            }
        }

        // Show toast notification
        function showToast(message) {
            // Simple toast implementation
            const toast = document.createElement('div');
            toast.className = 'position-fixed bottom-0 end-0 p-3';
            toast.style.zIndex = '9999';
            toast.innerHTML = `
                <div class="toast show" role="alert">
                    <div class="toast-body bg-success text-white">
                        ${message}
                    </div>
                </div>
            `;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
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
