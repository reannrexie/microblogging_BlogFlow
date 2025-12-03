<?php
define('PREVENT_DIRECT_ACCESS', TRUE);

// Quick script to create announcement tables
require_once 'app/config/database.php';

try {
    // Use the database config from the file
    $db = $database['main'];
    
    $pdo = new PDO(
        "mysql:host={$db['hostname']};port={$db['port']};dbname={$db['database']}",
        $db['username'],
        $db['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "✓ Connected to database: {$db['database']}\n\n";
    
    $sql = file_get_contents(__DIR__ . '/create_announcements_tables_fixed.sql');
    
    // Split by semicolon to execute multiple statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
            $firstLine = strtok($statement, "\n");
            echo "✓ Executed: " . substr($firstLine, 0, 70) . "...\n";
        }
    }
    
    echo "\n✅ SUCCESS! Announcement tables created successfully!\n\n";
    echo "Tables created:\n";
    echo "  - announcements (id, admin_id, title, content, type, priority, is_active, created_at, expires_at)\n";
    echo "  - announcement_views (id, announcement_id, user_id, viewed_at)\n\n";
    echo "You can now access: http://localhost:3005/admin/announcements\n";
    
} catch (PDOException $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "\nPlease check your database credentials in app/config/database.php\n";
    echo "Current database: mockdata\n";
}
