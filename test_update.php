<?php
// Test update functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $pdo = new PDO('mysql:host=localhost;dbname=mockdata', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Testing UPDATE functionality ===\n\n";
    
    // Get current user data
    $stmt = $pdo->query("SELECT id, username, email, bio FROM users WHERE username = 'Rean'");
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "Current user data:\n";
        print_r($user);
        
        // Try to update bio
        $testBio = "Test bio - " . date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("UPDATE users SET bio = ? WHERE id = ?");
        $result = $stmt->execute([$testBio, $user['id']]);
        
        echo "\n\nUpdate result: " . ($result ? "SUCCESS" : "FAILED") . "\n";
        echo "Rows affected: " . $stmt->rowCount() . "\n";
        
        // Verify update
        $stmt = $pdo->query("SELECT id, username, email, bio FROM users WHERE username = 'Rean'");
        $updated = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "\n\nUpdated user data:\n";
        print_r($updated);
        
    } else {
        echo "User 'Rean' not found\n";
    }
    
} catch(Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
