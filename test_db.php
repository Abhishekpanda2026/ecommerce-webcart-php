<?php
// Test database connection
include 'config/database.php';

echo "Database Connection Test\n";
echo "======================\n";

if ($conn) {
    echo "✓ Successfully connected to MySQL\n";
    
    // Check if database exists
    $result = $conn->query("SHOW DATABASES LIKE 'ecommerce'");
    if ($result->num_rows > 0) {
        echo "✓ Database 'ecommerce' exists\n";
    } else {
        echo "✗ Database 'ecommerce' does not exist\n";
    }
    
    // Try to select the database
    if ($conn->select_db('ecommerce')) {
        echo "✓ Successfully selected database 'ecommerce'\n";
        
        // Check if tables exist
        $tables = ['categories', 'products', 'users', 'orders', 'order_items'];
        foreach ($tables as $table) {
            $result = $conn->query("SHOW TABLES LIKE '$table'");
            if ($result->num_rows > 0) {
                echo "✓ Table '$table' exists\n";
            } else {
                echo "✗ Table '$table' does not exist\n";
            }
        }
    } else {
        echo "✗ Failed to select database 'ecommerce'\n";
    }
} else {
    echo "✗ Failed to connect to MySQL\n";
}

$conn->close();
?>