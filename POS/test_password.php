<?php
/**
 * Password Hash Test
 * Tests if the password hashes in the database are correct
 */

echo "<h2>Password Hash Test</h2>";

// Connect to database
try {
    $db = new PDO("mysql:host=localhost;dbname=pos_system", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Get admin user
$stmt = $db->query("SELECT username, password FROM users WHERE username = 'admin'");
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<h3>Admin User Password Test</h3>";
echo "Username: " . $admin['username'] . "<br>";
echo "Stored Hash: " . $admin['password'] . "<br><br>";

// Test password verification
$test_password = "admin123";
echo "Testing password: <strong>" . $test_password . "</strong><br>";

if (password_verify($test_password, $admin['password'])) {
    echo "<span style='color: green; font-size: 20px;'>✅ Password verification SUCCESSFUL!</span><br>";
    echo "<p>The password 'admin123' is correct.</p>";
} else {
    echo "<span style='color: red; font-size: 20px;'>❌ Password verification FAILED!</span><br>";
    echo "<p><strong>This is the problem!</strong> The password hash in the database doesn't match 'admin123'.</p>";
    
    // Generate new hash
    $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
    echo "<hr>";
    echo "<h3>Fix Required:</h3>";
    echo "<p>Run this SQL query in phpMyAdmin:</p>";
    echo "<pre style='background: #f4f4f4; padding: 10px; border: 1px solid #ddd;'>";
    echo "UPDATE users SET password = '$new_hash' WHERE username = 'admin';";
    echo "</pre>";
}

echo "<hr>";
echo "<h3>Quick Fix Button</h3>";

// Check if fix button was clicked
if (isset($_GET['fix'])) {
    $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Update both admin and cashier
    $update = $db->prepare("UPDATE users SET password = ? WHERE username IN ('admin', 'cashier')");
    $update->execute([$new_hash]);
    
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px;'>";
    echo "✅ <strong>Both passwords updated successfully!</strong><br>";
    echo "<ul style='margin: 10px 0;'>";
    echo "<li>Admin: admin / admin123</li>";
    echo "<li>Cashier: cashier / admin123</li>";
    echo "</ul>";
    echo "<a href='http://192.168.100.21/POS' style='color: #155724; font-weight: bold;'>Go to Login Page</a>";
    echo "</div>";
} else {
    echo "<form method='GET'>";
    echo "<button type='submit' name='fix' value='1' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;'>";
    echo "🔧 Fix All User Passwords Now";
    echo "</button>";
    echo "</form>";
    echo "<p><small>This will reset both admin and cashier passwords to 'admin123'</small></p>";
}
?>
