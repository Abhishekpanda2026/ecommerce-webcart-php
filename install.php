<?php
// Installation script for ShopEasy e-commerce
include 'config/database.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>ShopEasy Installation</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body>
<div class='container mt-5'>
    <div class='row justify-content-center'>
        <div class='col-md-8'>
            <div class='card'>
                <div class='card-header'>
                    <h3>ShopEasy Installation</h3>
                </div>
                <div class='card-body'>";

try {
    // Create database
    echo "<p>Creating database 'ecommerce'...</p>";
    $conn->query("CREATE DATABASE IF NOT EXISTS ecommerce");
    
    // Select database
    $conn->select_db('ecommerce');
    
    // Create categories table
    echo "<p>Creating categories table...</p>";
    $sql = "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Create products table
    echo "<p>Creating products table...</p>";
    $sql = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        image VARCHAR(255),
        stock INT DEFAULT 0,
        status TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
    )";
    $conn->query($sql);
    
    // Create users table
    echo "<p>Creating users table...</p>";
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Create orders table
    echo "<p>Creating orders table...</p>";
    $sql = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total_amount DECIMAL(10, 2) NOT NULL,
        status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        shipping_address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $conn->query($sql);
    
    // Create order_items table
    echo "<p>Creating order_items table...</p>";
    $sql = "CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )";
    $conn->query($sql);
    
    // Insert sample categories
    echo "<p>Inserting sample categories...</p>";
    $sql = "INSERT IGNORE INTO categories (id, name, description) VALUES
        (1, 'Electronics', 'Electronic devices and gadgets'),
        (2, 'Clothing', 'Apparel and fashion accessories'),
        (3, 'Home & Kitchen', 'Home appliances and kitchenware'),
        (4, 'Books', 'Books and educational materials')";
    $conn->query($sql);
    
    // Insert sample products
    echo "<p>Inserting sample products...</p>";
    $sql = "INSERT IGNORE INTO products (id, category_id, name, description, price, stock, image) VALUES
        (1, 1, 'Smartphone XYZ', 'Latest smartphone with advanced features', 699.99, 50, 'smartphone.jpg'),
        (2, 1, 'Laptop ABC', 'High-performance laptop for work and gaming', 1299.99, 30, 'laptop.jpg'),
        (3, 2, 'Casual T-Shirt', 'Comfortable cotton t-shirt for everyday wear', 19.99, 100, 'tshirt.jpg'),
        (4, 2, 'Designer Jeans', 'Stylish jeans with perfect fit', 49.99, 75, 'jeans.jpg'),
        (5, 3, 'Coffee Maker', 'Automatic coffee maker with timer', 89.99, 40, 'coffee-maker.jpg'),
        (6, 3, 'Blender', 'Powerful blender for smoothies and shakes', 59.99, 60, 'blender.jpg'),
        (7, 4, 'Programming Guide', 'Complete guide to modern programming', 29.99, 120, 'programming-book.jpg'),
        (8, 4, 'Cookbook', 'Delicious recipes for home cooking', 24.99, 80, 'cookbook.jpg')";
    $conn->query($sql);
    
    echo "<div class='alert alert-success'>
            <h4>Installation Successful!</h4>
            <p>The ShopEasy e-commerce database has been successfully installed.</p>
            <p>You can now access your website at: <a href='index.php'>Homepage</a></p>
          </div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>
            <h4>Installation Failed!</h4>
            <p>Error: " . $e->getMessage() . "</p>
          </div>";
}

echo "</div>
                <div class='card-footer'>
                    <p class='mb-0'>For security reasons, please delete this install.php file after installation.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>";

$conn->close();
?>