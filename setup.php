<?php
// Simple Setup Script
$host = 'localhost';
$user = 'root';
$pass = '';

echo "<h3>Inventory Management System Setup</h3>";

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read SQL file
    $sql = file_get_contents(__DIR__ . '/database.sql');
    
    // Execute SQL basic setup
    $pdo->exec($sql);
    echo "Database and core tables created successfully.<br>";

    // Now insert the default admin correctly
    $db = new PDO("mysql:host=$host;dbname=inventory_db", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $username = 'admin';
    $password = 'admin123';
    
    // Generate valid bcrypt hash
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Create random API token
    $api_token = bin2hex(random_bytes(32));

    // Clear previous users to avoid conflicts if re-running
    $db->exec("DELETE FROM users WHERE username = 'admin'");

    $stmt = $db->prepare("INSERT INTO users (username, password, role, api_token) VALUES (:user, :pass, 'admin', :token)");
    $stmt->execute(['user' => $username, 'pass' => $hashed_password, 'token' => $api_token]);

    echo "Admin user 'admin' created successfully with password 'admin123'.<br>";
    echo "<br><a href='index.php'>Go to Welcome page / Login</a>";

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
