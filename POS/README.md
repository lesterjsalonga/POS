# POS System with QR Code Scanner

A complete local network Point-of-Sale (POS) system with QR code scanning integration for tablet devices. Built with PHP, MySQL, and modern web technologies, designed to run entirely offline on your local network.

![POS System](https://img.shields.io/badge/Version-1.0-blue) ![PHP](https://img.shields.io/badge/PHP-7.4+-green) ![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)

## 🎯 Features

### Core Functionality
- ✅ **User Authentication** - Admin and Cashier roles
- ✅ **Product Management** - Full CRUD operations (Admin only)
- ✅ **QR Code Integration** - Scan products with tablet camera
- ✅ **POS Interface** - Intuitive cashier checkout system
- ✅ **Cart Management** - Session-based shopping cart
- ✅ **Payment Processing** - Calculate totals, payment, and change
- ✅ **Receipt Generation** - Printable transaction receipts
- ✅ **Sales Reports** - Daily/date range revenue reports
- ✅ **Stock Management** - Automatic stock deduction after sales
- ✅ **QR Code Generator** - Generate QR codes for products

### Technical Features
- 📱 Mobile-responsive design with Bootstrap 5
- 🔒 Secure password hashing
- 🎨 Modern, clean UI
- 🔊 Audio feedback on successful scans
- ⚡ Real-time cart synchronization
- 🖨️ Print-optimized receipts
- 🌐 Local network support (no internet required)

## 📋 Requirements

### Server
- **XAMPP** or **Laragon** (or any LAMP/WAMP stack)
- **PHP** 7.4 or higher
- **MySQL** 5.7 or higher
- **Apache** web server

### Client Devices
- **Computer**: Modern web browser (Chrome, Firefox, Edge)
- **Tablet**: Mobile browser with camera access (for QR scanning)

## 🚀 Installation Guide

### Step 1: Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)
2. Install XAMPP to `C:\xampp` (default location)
3. Start **Apache** and **MySQL** from XAMPP Control Panel

### Step 2: Setup Project Files

1. Copy the entire `POS` folder to `C:\xampp\htdocs\`
2. Your project path should be: `C:\xampp\htdocs\POS`

### Step 3: Create Database

1. Open your web browser and go to: `http://localhost/phpmyadmin`
2. Click on **"New"** in the left sidebar
3. Create a new database named: `pos_system`
4. Click on the `pos_system` database
5. Click on the **"Import"** tab
6. Choose file: `C:\xampp\htdocs\POS\database\schema.sql`
7. Click **"Go"** to import

**Or use SQL tab:**
1. Click on `pos_system` database
2. Click **"SQL"** tab
3. Copy and paste contents of `schema.sql`
4. Click **"Go"**

### Step 4: Configure Base URL

#### For Local Computer Only:
No changes needed. Default is `http://localhost/POS`

#### For Network Access (Computer + Tablet):

1. Find your computer's local IP address:
   - Open Command Prompt (Windows: `cmd`)
   - Type: `ipconfig`
   - Look for **IPv4 Address** (e.g., `192.168.1.100`)

2. Edit the config file:
   - Open: `C:\xampp\htdocs\POS\config\config.php`
   - Find line: `define('BASE_URL', 'http://localhost/POS');`
   - Change to: `define('BASE_URL', 'http://192.168.100.21/POS');`
   - Replace `192.168.1.100` with YOUR computer's IP address
   - Save the file

### Step 5: Access the System

#### On Computer:
- URL: `http://localhost/POS/views/login.php`
- Or network: `http://192.168.1.100/POS/views/login.php`

#### On Tablet (same Wi-Fi network):
- URL: `http://192.168.1.100/POS/views/scanner.php`
- Replace with your computer's IP address

## 🔐 Default Login Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Access**: Full dashboard, product management, reports

### Cashier Account
- **Username**: `cashier`
- **Password**: `admin123`
- **Access**: POS terminal only

> ⚠️ **Important**: Change these passwords after first login for security!

## 📁 Project Structure

```
POS/
├── api/                    # REST API endpoints
│   ├── login.php          # User authentication
│   ├── logout.php         # Session destruction
│   ├── products.php       # Product CRUD
│   ├── scan.php           # QR code processing
│   ├── cart.php           # Cart management
│   ├── checkout.php       # Transaction processing
│   └── sales.php          # Sales reports
├── config/                 # Configuration files
│   ├── config.php         # Global settings & helpers
│   └── database.php       # Database connection class
├── database/               # Database files
│   └── schema.sql         # Database schema & sample data
├── public/                 # Public assets
│   └── assets/
│       ├── css/
│       │   └── style.css  # Custom styles
│       ├── js/
│       └── images/
├── views/                  # Frontend pages
│   ├── login.php          # Login page
│   ├── dashboard.php      # Admin dashboard
│   ├── pos.php            # POS terminal
│   ├── scanner.php        # QR scanner (tablet)
│   └── receipt.php        # Receipt viewer
└── README.md              # This file
```

## 🎮 How to Use

### For Admin Users

1. **Login** with admin credentials
2. **Manage Products**:
   - Click "Add Product" to create new items
   - Set Product Code, Name, Price, Stock, and QR Code Value
   - Edit or delete existing products
   - Generate QR codes for printing
3. **View Reports**:
   - Switch to "Sales Reports" tab
   - Filter by date range
   - View transaction details

### For Cashiers

1. **Login** with cashier credentials
2. **Process Sales**:
   - Search and click products to add to cart
   - Or use "Open Tablet Scanner" for QR scanning
   - Adjust quantities as needed
   - Enter amount paid
   - Click "Complete Transaction"
3. **Print Receipt** (opens automatically)

### Using Tablet Scanner

1. Open scanner page on tablet: `http://[YOUR-IP]/POS/views/scanner.php`
2. Grant camera permissions when prompted
3. Point camera at product QR code
4. Wait for beep and confirmation
5. Product automatically added to cart
6. Cart syncs with main POS terminal

## 🔧 Troubleshooting

### Database Connection Error
- Check MySQL is running in XAMPP
- Verify database name is `pos_system`
- Check credentials in `config/database.php`

### Cannot Access from Tablet
- Ensure computer and tablet are on same Wi-Fi network
- Check Windows Firewall isn't blocking Apache
- Verify you're using correct IP address in config
- Try disabling Windows Firewall temporarily for testing

### Camera Not Working on Scanner
- Check browser permissions (must allow camera access)
- HTTPS may be required for some browsers (use `localhost` on tablet simulator)
- Try different browser (Chrome recommended)

### Products Not Showing
- Verify database import was successful
- Check browser console for JavaScript errors
- Ensure Apache and MySQL are running

### QR Code Not Scanning
- Ensure QR code contains exact `qr_code_value` from database
- Test with sample QR codes (e.g., `QR_P001`, `QR_P002`)
- Improve lighting conditions
- Hold camera steady at appropriate distance

## 📊 API Documentation

### Authentication

#### POST `/api/login.php`
```json
// Request
{
  "username": "admin",
  "password": "admin123"
}

// Response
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

### Products

#### GET `/api/products.php`
Returns all products

#### GET `/api/products.php?id=1`
Returns single product

#### POST `/api/products.php`
Create new product (admin only)

#### PUT `/api/products.php`
Update product (admin only)

#### DELETE `/api/products.php`
Delete product (admin only)

### QR Scan

#### POST `/api/scan.php`
```json
// Request
{
  "qr_code": "QR_P001"
}

// Response
{
  "success": true,
  "message": "Product found",
  "product": {
    "id": 1,
    "name": "Coca Cola 500ml",
    "price": "1.50",
    "stock_quantity": 100,
    ...
  }
}
```

### Cart

#### GET `/api/cart.php`
Get cart contents

#### POST `/api/cart.php`
Add item to cart

#### DELETE `/api/cart.php?product_id=1`
Remove item from cart

#### DELETE `/api/cart.php`
Clear entire cart

### Checkout

#### POST `/api/checkout.php`
```json
// Request
{
  "amount_paid": 10.00
}

// Response
{
  "success": true,
  "sale_id": 1,
  "sale_number": "SALE-20260217-ABC123",
  "total_amount": "8.50",
  "amount_paid": "10.00",
  "change": "1.50"
}
```

### Sales

#### GET `/api/sales.php`
Get all sales

#### GET `/api/sales.php?start_date=2024-01-01&end_date=2024-12-31`
Get sales with date filter

#### GET `/api/sales.php?id=1`
Get single sale details

## 🎨 Customization

### Change Colors
Edit `public/assets/css/style.css`:
```css
:root {
    --primary-color: #0d6efd;
    --success-color: #198754;
    --danger-color: #dc3545;
}
```

### Add More Products
1. Login as admin
2. Dashboard → Products → Add Product
3. Fill in details and save
4. Generate QR code for printing

### Modify Receipt Template
Edit `views/receipt.php` to customize receipt layout and content.

## 🛡️ Security Notes

- Passwords are hashed using PHP `password_hash()`
- Session-based authentication
- Admin-only routes protected with `requireAdmin()`
- SQL injection prevention via PDO prepared statements
- Input validation on all API endpoints

## 📝 Sample Data

The system comes with:
- 2 users (admin, cashier)
- 10 sample products
- QR codes: `QR_P001` through `QR_P010`

## 🔮 Future Enhancements (Optional)

- Export sales to CSV/PDF
- Multiple payment methods
- Customer management
- Inventory alerts for low stock
- Barcode support (in addition to QR)
- Multi-currency support
- Employee performance tracking

## 📞 Support

For issues or questions:
1. Check Troubleshooting section above
2. Verify all installation steps completed
3. Check browser console for errors (F12)
4. Review Apache/MySQL error logs in XAMPP

## 📄 License

This project is provided as-is for educational and commercial use.

## 👨‍💻 Demo Credentials Summary

| Role | Username | Password | Access |
|------|----------|----------|--------|
| Admin | `admin` | `admin123` | Full system access |
| Cashier | `cashier` | `admin123` | POS terminal only |

---

**Built with ❤️ for local businesses**

*Version 1.0 - Ready for deployment & demonstration*
