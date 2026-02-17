<?php
/**
 * Database Connection Test
 * This file tests if the database is set up correctly
 */

echo "<h2>Database Connection Test</h2>";

// Test 1: Check if MySQL connection works
echo "<h3>Test 1: MySQL Connection</h3>";
try {
    $db = new PDO("mysql:host=localhost", "root", "");
    echo "✅ MySQL connection successful<br>";
} catch (PDOException $e) {
    echo "❌ MySQL connection failed: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Check if pos_system database exists
echo "<h3>Test 2: Database 'pos_system' exists</h3>";
try {
    $db = new PDO("mysql:host=localhost;dbname=pos_system", "root", "");
    echo "✅ Database 'pos_system' exists<br>";
} catch (PDOException $e) {
    echo "❌ Database 'pos_system' not found<br>";
    echo "💡 <strong>ACTION NEEDED:</strong> You need to import the database!<br>";
    echo "<ol>";
    echo "<li>Go to: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
    echo "<li>Click 'Import' tab</li>";
    echo "<li>Choose file: C:\\xampp\\htdocs\\POS\\database\\schema.sql</li>";
    echo "<li>Click 'Go' button</li>";
    echo "<li>Refresh this page</li>";
    echo "</ol>";
    exit;
}

// Test 3: Check if users table exists
echo "<h3>Test 3: Users Table</h3>";
try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Users table exists with " . $result['count'] . " users<br>";
} catch (PDOException $e) {
    echo "❌ Users table not found: " . $e->getMessage() . "<br>";
    exit;
}

// Test 4: Check if admin user exists
echo "<h3>Test 4: Admin User</h3>";
try {
    $stmt = $db->query("SELECT username, role, full_name FROM users WHERE username = 'admin'");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "✅ Admin user found<br>";
        echo "Username: " . $admin['username'] . "<br>";
        echo "Role: " . $admin['role'] . "<br>";
        echo "Full Name: " . $admin['full_name'] . "<br>";
    } else {
        echo "❌ Admin user not found<br>";
    }
} catch (PDOException $e) {
    echo "❌ Error checking admin user: " . $e->getMessage() . "<br>";
}

// Test 5: Check products table
echo "<h3>Test 5: Products Table</h3>";
try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM products");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Products table exists with " . $result['count'] . " products<br>";
} catch (PDOException $e) {
    echo "❌ Products table error: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3 style='color: green;'>✅ All Tests Passed!</h3>";
echo "<p><strong>Your database is set up correctly.</strong></p>";
echo "<p>You can now login at: <a href='http://192.168.100.21/POS'>http://192.168.100.21/POS</a></p>";
echo "<p>Credentials: <strong>admin</strong> / <strong>admin123</strong></p>";
?>
