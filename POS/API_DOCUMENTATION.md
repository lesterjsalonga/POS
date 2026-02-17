# API Documentation - POS System

Complete REST API reference for the POS system.

## Base URL

```
http://localhost/POS/api
```

Or for network access:
```
http://[YOUR-IP]/POS/api
```

## Authentication

Most endpoints require an active session. Login first to create a session.

---

## Endpoints

### 1. Authentication

#### Login
**POST** `/login.php`

Authenticate user and create session.

**Request:**
```json
{
  "username": "admin",
  "password": "admin123"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Login successful",
  "user": {
    "id": 1,
    "username": "admin",
    "role": "admin",
    "full_name": "Administrator"
  }
}
```

**Error Response (401):**
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

---

#### Logout
**POST** `/logout.php`

Destroy user session.

**Success Response (200):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

### 2. Products

#### Get All Products
**GET** `/products.php`

Retrieve all products.

**Success Response (200):**
```json
{
  "success": true,
  "products": [
    {
      "id": 1,
      "product_code": "P001",
      "name": "Coca Cola 500ml",
      "description": "Refreshing cola beverage",
      "price": "1.50",
      "stock_quantity": 100,
      "qr_code_value": "QR_P001",
      "created_at": "2024-01-15 10:30:00",
      "updated_at": "2024-01-15 10:30:00"
    },
    ...
  ]
}
```

---

#### Get Single Product
**GET** `/products.php?id=1`

Retrieve specific product by ID.

**Success Response (200):**
```json
{
  "success": true,
  "product": {
    "id": 1,
    "product_code": "P001",
    "name": "Coca Cola 500ml",
    "price": "1.50",
    ...
  }
}
```

**Error Response (404):**
```json
{
  "success": false,
  "message": "Product not found"
}
```

---

#### Create Product (Admin Only)
**POST** `/products.php`

Create a new product.

**Request:**
```json
{
  "product_code": "P011",
  "name": "New Product",
  "description": "Product description",
  "price": 5.99,
  "stock_quantity": 50,
  "qr_code_value": "QR_P011"
}
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "Product created successfully",
  "product_id": 11
}
```

**Error Response (400):**
```json
{
  "success": false,
  "message": "Field product_code is required"
}
```

---

#### Update Product (Admin Only)
**PUT** `/products.php`

Update existing product.

**Request:**
```json
{
  "id": 1,
  "product_code": "P001",
  "name": "Updated Name",
  "description": "Updated description",
  "price": 2.00,
  "stock_quantity": 150,
  "qr_code_value": "QR_P001"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Product updated successfully"
}
```

---

#### Delete Product (Admin Only)
**DELETE** `/products.php`

Delete a product.

**Request:**
```json
{
  "id": 1
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Product deleted successfully"
}
```

---

### 3. QR Code Scanning

#### Scan QR Code
**POST** `/scan.php`

Scan QR code and retrieve product information.

**Request:**
```json
{
  "qr_code": "QR_P001"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Product found",
  "product": {
    "id": 1,
    "product_code": "P001",
    "name": "Coca Cola 500ml",
    "price": "1.50",
    "stock_quantity": 100,
    "qr_code_value": "QR_P001",
    ...
  }
}
```

**Out of Stock Response (400):**
```json
{
  "success": false,
  "message": "Product is out of stock",
  "product": { ... }
}
```

**Not Found Response (404):**
```json
{
  "success": false,
  "message": "Product not found with QR code: QR_P999"
}
```

---

### 4. Shopping Cart

#### Get Cart
**GET** `/cart.php`

Retrieve current cart contents.

**Success Response (200):**
```json
{
  "success": true,
  "cart": [
    {
      "product_id": 1,
      "name": "Coca Cola 500ml",
      "price": 1.50,
      "quantity": 2
    },
    ...
  ],
  "total": "15.50",
  "item_count": 5
}
```

---

#### Add to Cart
**POST** `/cart.php`

Add item to cart or update quantity.

**Request:**
```json
{
  "product_id": 1,
  "name": "Coca Cola 500ml",
  "price": 1.50,
  "quantity": 1
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Item added to cart",
  "cart": [ ... ]
}
```

---

#### Remove from Cart
**DELETE** `/cart.php?product_id=1`

Remove specific item from cart.

**Success Response (200):**
```json
{
  "success": true,
  "message": "Item removed from cart"
}
```

---

#### Clear Cart
**DELETE** `/cart.php`

Clear entire cart.

**Success Response (200):**
```json
{
  "success": true,
  "message": "Cart cleared"
}
```

---

### 5. Checkout

#### Complete Transaction
**POST** `/checkout.php`

Process payment and save transaction.

**Request:**
```json
{
  "amount_paid": 20.00
}
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "Transaction completed successfully",
  "sale_id": 1,
  "sale_number": "SALE-20260217-A1B2C3",
  "total_amount": "15.50",
  "amount_paid": "20.00",
  "change": "4.50"
}
```

**Insufficient Payment Response (400):**
```json
{
  "success": false,
  "message": "Insufficient payment"
}
```

**Empty Cart Response (400):**
```json
{
  "success": false,
  "message": "Cart is empty"
}
```

---

### 6. Sales & Reports

#### Get All Sales
**GET** `/sales.php`

Retrieve all sales records.

**Success Response (200):**
```json
{
  "success": true,
  "sales": [
    {
      "id": 1,
      "sale_number": "SALE-20260217-A1B2C3",
      "user_id": 1,
      "cashier_name": "Administrator",
      "total_amount": "15.50",
      "amount_paid": "20.00",
      "change_amount": "4.50",
      "sale_date": "2024-01-15 14:30:00"
    },
    ...
  ],
  "count": 10,
  "total_revenue": "1250.75"
}
```

---

#### Get Sales with Date Filter
**GET** `/sales.php?start_date=2024-01-01&end_date=2024-01-31`

Filter sales by date range.

**Query Parameters:**
- `start_date` (optional): Start date (YYYY-MM-DD)
- `end_date` (optional): End date (YYYY-MM-DD)

**Success Response:** Same as "Get All Sales"

---

#### Get Sale Details
**GET** `/sales.php?id=1`

Get specific sale with line items.

**Success Response (200):**
```json
{
  "success": true,
  "sale": {
    "id": 1,
    "sale_number": "SALE-20260217-A1B2C3",
    "cashier_name": "Administrator",
    "total_amount": "15.50",
    "amount_paid": "20.00",
    "change_amount": "4.50",
    "sale_date": "2024-01-15 14:30:00",
    "items": [
      {
        "id": 1,
        "sale_id": 1,
        "product_id": 1,
        "product_name": "Coca Cola 500ml",
        "price": "1.50",
        "quantity": 2,
        "subtotal": "3.00"
      },
      ...
    ]
  }
}
```

**Error Response (404):**
```json
{
  "success": false,
  "message": "Sale not found"
}
```

---

## Error Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 201 | Created - Resource created successfully |
| 400 | Bad Request - Invalid input |
| 401 | Unauthorized - Authentication required |
| 404 | Not Found - Resource not found |
| 405 | Method Not Allowed - Wrong HTTP method |
| 500 | Server Error - Internal server error |

---

## Session Management

- Sessions are automatically created on successful login
- Sessions persist across requests
- Cart data stored in session
- Call `/logout.php` to destroy session

---

## Admin-Only Endpoints

The following operations require admin role:

- POST `/products.php` - Create product
- PUT `/products.php` - Update product
- DELETE `/products.php` - Delete product

Attempting these as non-admin will return 403 Forbidden or redirect to POS.

---

## Testing the API

### Using Browser Console:

```javascript
// Login
fetch('http://localhost/POS/api/login.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    username: 'admin',
    password: 'admin123'
  })
}).then(r => r.json()).then(console.log);

// Get products
fetch('http://localhost/POS/api/products.php')
  .then(r => r.json())
  .then(console.log);

// Scan QR code
fetch('http://localhost/POS/api/scan.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ qr_code: 'QR_P001' })
}).then(r => r.json()).then(console.log);
```

### Using Postman or curl:

```bash
# Login
curl -X POST http://localhost/POS/api/login.php \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'

# Get products
curl http://localhost/POS/api/products.php

# Scan QR
curl -X POST http://localhost/POS/api/scan.php \
  -H "Content-Type: application/json" \
  -d '{"qr_code":"QR_P001"}'
```

---

## Notes

- All timestamps in UTC
- Prices in USD (2 decimal places)
- QR codes must be unique per product
- Cart syncs across POS and Scanner in real-time
- Stock automatically decrements on checkout

---

*Last Updated: February 17, 2026*
