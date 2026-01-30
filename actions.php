<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $categoryName = $_POST['category'];
    $stock = $_POST['stock'];
    $discount = $_POST['discount'];

    // Get category_id from categories table
    $catStmt = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
    $catStmt->execute([$categoryName]);
    $categoryRow = $catStmt->fetch();
    $category_id = $categoryRow ? $categoryRow['id'] : null;

    // Handle Image Upload
    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . '_' . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            $imagePath = $targetFilePath;
        }
    }

    $sql = "INSERT INTO products (name, description, price, category_id, stock, image, discount, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $description, $price, $category_id, $stock, $imagePath, $discount]);

    header("Location: admin.php?success=added");
    exit();

} elseif ($action == 'edit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $categoryName = $_POST['category'];
    $stock = $_POST['stock'];
    $discount = $_POST['discount'];

    // Get category_id from categories table
    $catStmt = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
    $catStmt->execute([$categoryName]);
    $categoryRow = $catStmt->fetch();
    $category_id = $categoryRow ? $categoryRow['id'] : null;

    // Handle Image Upload (Optional)
    $imageUpdate = "";
    $params = [$name, $description, $price, $category_id, $stock, $discount];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . '_' . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            $imageUpdate = ", image = ?";
            $params[] = $targetFilePath;
        }
    }

    $params[] = $id;
    $sql = "UPDATE products SET name = ?, description = ?, price = ?, category_id = ?, stock = ?, discount = ? $imageUpdate WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header("Location: admin.php?success=updated");
    exit();

} elseif ($action == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    // Optional: Delete physical image file
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if ($product && !empty($product['image']) && file_exists($product['image'])) {
        unlink($product['image']);
    }

    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: admin.php?success=deleted");
    exit();
}
