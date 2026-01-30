<?php
// Database Setup Script
require_once 'db.php';

echo "<h2>Database Setup - My Vitamin Store</h2>";
echo "<hr>";

try {
    // Drop existing tables if needed (optional - comment out if you want to keep data)
    // $pdo->exec("DROP TABLE IF EXISTS products");
    // $pdo->exec("DROP TABLE IF EXISTS categories");
    // $pdo->exec("DROP TABLE IF EXISTS users");

    // Create Categories Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        status ENUM('active', 'inactive') DEFAULT 'active',
        display_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "✓ Categories table created successfully!<br>";

    // Create Products Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        old_price DECIMAL(10, 2),
        image VARCHAR(255),
        stock INT DEFAULT 0,
        discount DECIMAL(5, 2) DEFAULT 0.00,
        rating DECIMAL(3, 2) DEFAULT 5.00,
        reviews_count INT DEFAULT 0,
        status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
    )");
    echo "✓ Products table created successfully!<br>";

    // Create Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Users table created successfully!<br>";

    // Insert default admin user
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password) VALUES (?, ?)");
    $stmt->execute(['admin', '$2y$10$8Wv6p.GqVvR8ZfKgI8vTyu7EJRg6yO4fX4qR4XJ.j5p9U1e9oG.yG']);
    echo "✓ Default admin user created (username: admin, password: admin123)<br>";

    // Insert sample categories
    $categories = [
        ['Special Offers', 'Products with special discounts and offers', 1],
        ['New Items', 'Newly added products', 2],
        ['Top Sellers', 'Best selling products', 3],
        ['Supplements', 'Health supplements and vitamins', 4],
        ['Sports Nutrition', 'Sports and fitness nutrition products', 5],
        ['Homeopathy/Herbal', 'Natural and herbal remedies', 6],
        ['Health & Wellness', 'General health and wellness products', 7],
        ['Food & Snacks', 'Healthy food and snack options', 8],
        ['Personal Care', 'Personal care and hygiene products', 9],
        ['Pet Food', 'Pet nutrition and food products', 10]
    ];

    $stmt = $pdo->prepare("INSERT INTO categories (name, description, display_order) VALUES (?, ?, ?) 
                          ON DUPLICATE KEY UPDATE name=name");

    foreach ($categories as $category) {
        $stmt->execute($category);
    }
    echo "✓ Sample categories inserted successfully!<br>";

    echo "<hr>";
    echo "<h3 style='color: green;'>✅ Database setup completed successfully!</h3>";
    echo "<p><a href='index.php'>Go to Home Page</a> | <a href='login.php'>Go to Admin Login</a></p>";

} catch (PDOException $e) {
    echo "<h3 style='color: red;'>❌ Error: " . $e->getMessage() . "</h3>";
}
?>