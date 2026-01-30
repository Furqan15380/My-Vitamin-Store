<?php
// Database Update Script - Add category_id to existing products table
require_once 'db.php';

echo "<h2>Database Update - My Vitamin Store</h2>";
echo "<hr>";

try {
    // Check if category_id column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'category_id'");
    $column_exists = $stmt->rowCount() > 0;

    if (!$column_exists) {
        echo "Adding category_id column to products table...<br>";

        // Add category_id column
        $pdo->exec("ALTER TABLE products ADD COLUMN category_id INT AFTER id");
        echo "✓ category_id column added successfully!<br>";

        // Add foreign key constraint if categories table exists
        try {
            $pdo->exec("ALTER TABLE products ADD FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL");
            echo "✓ Foreign key constraint added successfully!<br>";
        } catch (PDOException $e) {
            echo "⚠ Could not add foreign key (categories table might not exist yet)<br>";
        }
    } else {
        echo "✓ category_id column already exists!<br>";
    }

    // Check if old_price column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'old_price'");
    $old_price_exists = $stmt->rowCount() > 0;

    if (!$old_price_exists) {
        echo "Adding old_price column to products table...<br>";
        $pdo->exec("ALTER TABLE products ADD COLUMN old_price DECIMAL(10, 2) AFTER price");
        echo "✓ old_price column added successfully!<br>";
    } else {
        echo "✓ old_price column already exists!<br>";
    }

    // Check if rating column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'rating'");
    $rating_exists = $stmt->rowCount() > 0;

    if (!$rating_exists) {
        echo "Adding rating column to products table...<br>";
        $pdo->exec("ALTER TABLE products ADD COLUMN rating DECIMAL(3, 2) DEFAULT 5.00 AFTER discount");
        echo "✓ rating column added successfully!<br>";
    } else {
        echo "✓ rating column already exists!<br>";
    }

    // Check if reviews_count column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'reviews_count'");
    $reviews_exists = $stmt->rowCount() > 0;

    if (!$reviews_exists) {
        echo "Adding reviews_count column to products table...<br>";
        $pdo->exec("ALTER TABLE products ADD COLUMN reviews_count INT DEFAULT 0 AFTER rating");
        echo "✓ reviews_count column added successfully!<br>";
    } else {
        echo "✓ reviews_count column already exists!<br>";
    }

    // Check if status column exists and is correct type
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'status'");
    $status_row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$status_row) {
        echo "Adding status column to products table...<br>";
        $pdo->exec("ALTER TABLE products ADD COLUMN status ENUM('active', 'inactive', 'out_of_stock') DEFAULT 'active' AFTER reviews_count");
        echo "✓ status column added successfully!<br>";
    } else {
        echo "✓ status column already exists!<br>";
    }

    // Check if updated_at column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'updated_at'");
    $updated_exists = $stmt->rowCount() > 0;

    if (!$updated_exists) {
        echo "Adding updated_at column to products table...<br>";
        $pdo->exec("ALTER TABLE products ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at");
        echo "✓ updated_at column added successfully!<br>";
    } else {
        echo "✓ updated_at column already exists!<br>";
    }

    // Check if old 'category' column exists (string type) and remove it
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'category'");
    $old_category_exists = $stmt->rowCount() > 0;

    if ($old_category_exists) {
        echo "Removing old 'category' column (string type)...<br>";
        $pdo->exec("ALTER TABLE products DROP COLUMN category");
        echo "✓ Old category column removed successfully!<br>";
    }

    echo "<hr>";
    echo "<h3 style='color: green;'>✅ Database update completed successfully!</h3>";
    echo "<p><strong>Products table structure is now up to date!</strong></p>";
    echo "<p><a href='index.php'>Go to Home Page</a> | <a href='admin.php'>Manage Products</a></p>";

} catch (PDOException $e) {
    echo "<h3 style='color: red;'>❌ Error: " . $e->getMessage() . "</h3>";
    echo "<p>Please make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP MySQL is running</li>";
    echo "<li>Database 'myvitaminstore' exists</li>";
    echo "<li>Products table exists</li>";
    echo "</ul>";
}
?>