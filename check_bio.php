<?php
// Check if bio column exists
try {
    $pdo = new PDO('mysql:host=localhost;dbname=mockdata', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Checking users table structure ===\n";
    $stmt = $pdo->query('DESCRIBE users');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $bioExists = false;
    foreach ($columns as $col) {
        echo $col['Field'] . " (" . $col['Type'] . ")\n";
        if ($col['Field'] === 'bio') {
            $bioExists = true;
        }
    }
    
    echo "\n=== Bio column exists: " . ($bioExists ? 'YES' : 'NO') . " ===\n";
    
    if ($bioExists) {
        echo "\n=== Sample user data ===\n";
        $stmt = $pdo->query('SELECT id, username, email, bio FROM users LIMIT 3');
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        print_r($users);
    } else {
        echo "\n!!! You need to add the bio column to your users table !!!\n";
        echo "Run this SQL command in phpMyAdmin:\n";
        echo "ALTER TABLE users ADD COLUMN bio TEXT NULL AFTER email;\n";
    }
    
} catch(Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
