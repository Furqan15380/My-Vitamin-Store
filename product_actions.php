<?php
session_start();
require_once 'db.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'add':
            // Handle image upload
            $image_filename = '';
            if (!empty($_FILES['image']['name'])) {
                $target_dir = "Images/";
                $image_filename = basename($_FILES['image']['name']);
                $target_file = $target_dir . $image_filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
            } elseif (!empty($_POST['image_filename'])) {
                $image_filename = $_POST['image_filename'];
            }

            $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, old_price, image, stock, discount, rating, reviews_count, status) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['category_id'],
                $_POST['name'],
                $_POST['description'],
                $_POST['price'],
                $_POST['old_price'] ?: null,
                $image_filename,
                $_POST['stock'],
                $_POST['discount'] ?? 0,
                $_POST['rating'] ?? 5.00,
                $_POST['reviews_count'] ?? 0,
                $_POST['status'] ?? 'active'
            ]);
            $_SESSION['success'] = "Product added successfully!";
            break;

        case 'edit':
            // Handle image upload
            $image_filename = $_POST['edit_image'] ?? '';
            if (!empty($_FILES['image']['name'])) {
                $target_dir = "Images/";
                $image_filename = basename($_FILES['image']['name']);
                $target_file = $target_dir . $image_filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
            } elseif (!empty($_POST['image_filename'])) {
                $image_filename = $_POST['image_filename'];
            }

            $stmt = $pdo->prepare("UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, old_price = ?, image = ?, 
                                   stock = ?, discount = ?, rating = ?, reviews_count = ?, status = ? WHERE id = ?");
            $stmt->execute([
                $_POST['category_id'],
                $_POST['name'],
                $_POST['description'],
                $_POST['price'],
                $_POST['old_price'] ?: null,
                $image_filename,
                $_POST['stock'],
                $_POST['discount'],
                $_POST['rating'],
                $_POST['reviews_count'],
                $_POST['status'],
                $_POST['id']
            ]);
            $_SESSION['success'] = "Product updated successfully!";
            break;

        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $_SESSION['success'] = "Product deleted successfully!";
            break;

        default:
            $_SESSION['error'] = "Invalid action!";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

header('Location: admin.php');
exit();
?>