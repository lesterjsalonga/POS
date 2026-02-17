<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Scanner - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        #reader {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            border-radius: 10px;
            overflow: hidden;
        }
        .scan-result {
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .success-flash {
            animation: flash 0.5s ease-in-out;
        }
        @keyframes flash {
            0%, 100% { background-color: transparent; }
            50% { background-color: rgba(40, 167, 69, 0.3); }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white text-center">
                        <h3 class="mb-0"><i class="bi bi-qr-code-scan"></i> QR Code Scanner</h3>
                        <small>Scan product QR codes to add to cart</small>
                    </div>
                    
                    <div class="card-body">
                        <!-- Scanner -->
                        <div id="reader" class="mb-3"></div>
                        
                        <!-- Status -->
                        <div id="status" class="alert alert-info text-center">
                            <i class="bi bi-camera"></i> Ready to scan. Point camera at QR code.
                        </div>
                        
                        <!-- Last Scanned Item -->
                        <div id="lastScanned" style="display: none;" class="card bg-light mb-3">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">Last Scanned:</h6>
                                <h5 id="lastProductName" class="mb-1"></h5>
                                <p class="mb-0">Price: <strong id="lastProductPrice"></strong></p>
                            </div>
                        </div>
                        
                        <!-- Cart Summary -->
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Cart Items</h6>
                                        <h3 class="mb-0" id="cartCount">0</h3>
                                    </div>
                                    <div class="text-end">
                                        <h6 class="mb-1">Total</h6>
                                        <h3 class="mb-0" id="cartTotal">$0.00</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <button class="btn btn-primary w-100" onclick="goToPOS()">
                            <i class="bi bi-arrow-left-circle"></i> Go to POS Terminal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Audio feedback -->
    <audio id="beepSound" preload="auto">
        <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBTGH0fPTgjMGHm7A7+OZQQ0OVKnm7alnGQU+ltTy0HkoByt9y+/glEILElyu5+6qXBYIPZrY8sf0Fxczh8/z14MzBhuZ4O/inUQ=" type="audio/wav">
    </audio>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <?php require_once __DIR__ . "/../config/config.php"; ?>
    <script>
        const API_URL = '<?php echo API_URL; ?>';
        const BASE_URL = '<?php echo BASE_URL; ?>';
        
        let html5QrCode;
        let isProcessing = false;
        let lastScannedCode = '';
        let lastScanTime = 0;

        // Initialize scanner with enhanced camera access
        async function initScanner() {
            html5QrCode = new Html5Qrcode("reader");
            
            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            };

            try {
                // Method 1: Try rear camera first
                showStatus('Initializing camera...', 'info');
                await html5QrCode.start(
                    { facingMode: "environment" },
                    config,
                    onScanSuccess,
                    onScanError
                );
                showStatus('Camera ready! Point at QR code.', 'success');
            } catch (err1) {
                console.log("Rear camera failed, trying alternatives:", err1);
                
                try {
                    // Method 2: Try any available camera
                    await html5QrCode.start(
                        { facingMode: "user" },
                        config,
                        onScanSuccess,
                        onScanError
                    );
                    showStatus('Camera ready! Point at QR code.', 'success');
                } catch (err2) {
                    console.log("Front camera failed, trying device enumeration:", err2);
                    
                    try {
                        // Method 3: Enumerate and use first available camera
                        const devices = await Html5Qrcode.getCameras();
                        if (devices && devices.length > 0) {
                            const cameraId = devices[0].id;
                            await html5QrCode.start(
                                cameraId,
                                config,
                                onScanSuccess,
                                onScanError
                            );
                            showStatus('Camera ready! Point at QR code.', 'success');
                        } else {
                            throw new Error("No cameras found");
                        }
                    } catch (err3) {
                        console.error("All camera methods failed:", err3);
                        showStatus('❌ Camera not available. Please ensure:<br>1. You granted camera permissions<br>2. Camera is not in use by another app<br>3. Using HTTPS or localhost', 'danger');
                    }
                }
            }
        }

        // Handle successful scan
        async function onScanSuccess(decodedText, decodedResult) {
            // Prevent duplicate scans within 2 seconds
            const now = Date.now();
            if (isProcessing || (decodedText === lastScannedCode && now - lastScanTime < 2000)) {
                return;
            }

            isProcessing = true;
            lastScannedCode = decodedText;
            lastScanTime = now;

            showStatus('Processing scan...', 'warning');

            try {
                // Step 1: Scan QR code to get product
                const scanResponse = await fetch(API_URL + '/scan.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ qr_code: decodedText })
                });

                const scanData = await scanResponse.json();

                if (scanData.success) {
                    const product = scanData.product;

                    // Step 2: Add to cart
                    const cartResponse = await fetch(API_URL + '/cart.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            product_id: product.id,
                            name: product.name,
                            price: product.price,
                            quantity: 1
                        })
                    });

                    const cartData = await cartResponse.json();

                    if (cartData.success) {
                        // Success!
                        playBeep();
                        flashSuccess();
                        showLastScanned(product);
                        showStatus('✓ Added to cart: ' + product.name, 'success');
                        updateCartSummary();
                    } else {
                        showStatus('Failed to add to cart', 'danger');
                    }
                } else {
                    showStatus('❌ ' + scanData.message, 'danger');
                    playErrorBeep();
                }
            } catch (error) {
                console.error('Scan processing error:', error);
                showStatus('Error processing scan', 'danger');
            } finally {
                isProcessing = false;
            }
        }

        // Handle scan errors (can be ignored for most cases)
        function onScanError(error) {
            // Ignore routine scanning errors
        }

        // Show status message
        function showStatus(message, type = 'info') {
            const statusDiv = document.getElementById('status');
            statusDiv.className = `alert alert-${type} text-center scan-result`;
            statusDiv.innerHTML = message;
        }

        // Show last scanned product
        function showLastScanned(product) {
            document.getElementById('lastScanned').style.display = 'block';
            document.getElementById('lastProductName').textContent = product.name;
            document.getElementById('lastProductPrice').textContent = '$' + parseFloat(product.price).toFixed(2);
        }

        // Flash screen green
        function flashSuccess() {
            document.body.classList.add('success-flash');
            setTimeout(() => {
                document.body.classList.remove('success-flash');
            }, 500);
        }

        // Play beep sound
        function playBeep() {
            const audio = document.getElementById('beepSound');
            audio.play().catch(e => console.log('Audio play failed:', e));
        }

        // Play error beep (lower pitch)
        function playErrorBeep() {
            // Could implement different sound for errors
            playBeep();
        }

        // Update cart summary
        async function updateCartSummary() {
            try {
                const response = await fetch(API_URL + '/cart.php');
                const data = await response.json();

                if (data.success) {
                    document.getElementById('cartCount').textContent = data.item_count;
                    document.getElementById('cartTotal').textContent = '$' + data.total;
                }
            } catch (error) {
                console.error('Error updating cart summary:', error);
            }
        }

        // Go to POS
        function goToPOS() {
            window.close(); // Try to close if opened from POS
            window.location.href = BASE_URL + '/views/pos.php';
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initScanner();
            updateCartSummary();
            
            // Auto-update cart summary every 3 seconds
            setInterval(updateCartSummary, 3000);
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
