<?php
require_once 'config.php';

// Drop and recreate admin table with correct hash
try {
    // Drop existing table
    $pdo->exec("DROP TABLE IF EXISTS admin_users");
    
    // Recreate table
    $pdo->exec("CREATE TABLE admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert admin with correct password hash
    $username = 'admin';
    $password = 'admin123';
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hashed]);
    
    echo "<h2 style='color:green'>✅ Admin Reset Successfully!</h2>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Password:</strong> admin123</p>";
    echo "<p>Hash stored: " . $hashed . "</p>";
    echo "<a href='admin-login.php'>Go to Login →</a>";
    
    // Verify it works
    echo "<hr><h3>Testing verification:</h3>";
    $test = password_verify('admin123', $hashed);
    echo $test ? "✅ Password verification works!" : "❌ Verification failed";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>