-- ============================================
-- POS System Database Schema
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS pos_system;
USE pos_system;

-- ============================================
-- Users Table
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'cashier') NOT NULL DEFAULT 'cashier',
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Products Table
-- ============================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    qr_code_value VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Sales Table
-- ============================================
CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    amount_paid DECIMAL(10, 2) NOT NULL,
    change_amount DECIMAL(10, 2) NOT NULL,
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Sale Items Table
-- ============================================
CREATE TABLE sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Insert Default Users
-- ============================================
-- Password: admin123 (hashed using password_hash)
INSERT INTO users (username, password, role, full_name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrator'),
('cashier', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cashier', 'Cashier User');

-- ============================================
-- Insert Sample Products
-- ============================================
INSERT INTO products (product_code, name, description, price, stock_quantity, qr_code_value) VALUES
('P001', 'Coca Cola 500ml', 'Refreshing cola beverage', 1.50, 100, 'QR_P001'),
('P002', 'Lay\'s Chips Original', 'Classic potato chips', 2.00, 75, 'QR_P002'),
('P003', 'Snickers Bar', 'Chocolate bar with peanuts', 1.25, 120, 'QR_P003'),
('P004', 'Water Bottle 1L', 'Purified drinking water', 0.75, 200, 'QR_P004'),
('P005', 'Coffee Americano', 'Hot brewed coffee', 3.00, 50, 'QR_P005'),
('P006', 'Sandwich Club', 'Triple decker club sandwich', 5.50, 30, 'QR_P006'),
('P007', 'Orange Juice 500ml', 'Fresh squeezed orange juice', 2.50, 60, 'QR_P007'),
('P008', 'Chocolate Donut', 'Glazed chocolate donut', 1.75, 80, 'QR_P008'),
('P009', 'Energy Drink', 'Boost energy drink', 3.25, 90, 'QR_P009'),
('P010', 'Gummy Bears Pack', 'Assorted fruit gummy bears', 2.25, 110, 'QR_P010');

-- ============================================
-- Create Indexes for Performance
-- ============================================
CREATE INDEX idx_products_qr_code ON products(qr_code_value);
CREATE INDEX idx_sales_date ON sales(sale_date);
CREATE INDEX idx_sales_user ON sales(user_id);
CREATE INDEX idx_sale_items_sale ON sale_items(sale_id);
