-- Create database
CREATE DATABASE IF NOT EXISTS ecommerce;
USE ecommerce;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    status TINYINT(1) DEFAULT 1, -- 1: active, 0: inactive
    is_featured TINYINT(1) DEFAULT 0, -- 1: featured, 0: not featured
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    payment_method ENUM('cod', 'online') DEFAULT 'cod',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES
('Electronics', 'Electronic devices and gadgets'),
('Clothing', 'Apparel and fashion accessories'),
('Home & Kitchen', 'Home appliances and kitchenware'),
('Books', 'Books and educational materials');

-- Insert sample products
INSERT INTO products (category_id, name, description, price, stock, image) VALUES
(1, 'Smartphone XYZ', 'Latest smartphone with advanced features', 699.99, 50, 'smartphone.jpg'),
(1, 'Laptop ABC', 'High-performance laptop for work and gaming', 1299.99, 30, 'laptop.jpg'),
(2, 'Casual T-Shirt', 'Comfortable cotton t-shirt for everyday wear', 19.99, 100, 'tshirt.jpg'),
(2, 'Designer Jeans', 'Stylish jeans with perfect fit', 49.99, 75, 'jeans.jpg'),
(3, 'Coffee Maker', 'Automatic coffee maker with timer', 89.99, 40, 'coffee-maker.jpg'),
(3, 'Blender', 'Powerful blender for smoothies and shakes', 59.99, 60, 'blender.jpg'),
(4, 'Programming Guide', 'Complete guide to modern programming', 29.99, 120, 'programming-book.jpg'),
(4, 'Cookbook', 'Delicious recipes for home cooking', 24.99, 80, 'cookbook.jpg');

-- Slider images table
CREATE TABLE IF NOT EXISTS slider_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample slider images
INSERT INTO slider_images (title, description, image_path, link, sort_order) VALUES
('Welcome to ShopEasy', 'Discover amazing products at unbeatable prices. Shop with confidence and enjoy fast delivery.', 'assets/images/hero-image.jpg', 'products.php', 1),
('Latest Electronics', 'Get the latest smartphones, laptops, and gadgets at exclusive prices.', 'assets/images/products/smartphone.jpg', 'category.php?id=1', 2),
('Fashion Collection', 'Discover our new collection of clothing and accessories.', 'assets/images/products/tshirt.jpg', 'category.php?id=2', 3);
