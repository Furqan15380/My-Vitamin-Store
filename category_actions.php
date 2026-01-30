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
            $stmt = $pdo->prepare("INSERT INTO categories (name, description, display_order, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $_POST['name'],
                $_POST['description'],
                $_POST['display_order'] ?? 0,
                $_POST['status'] ?? 'active'
            ]);
            $_SESSION['success'] = "Category added successfully!";
            break;

        case 'edit':
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ?, display_order = ?, status = ? WHERE id = ?");
            $stmt->execute([
                $_POST['name'],
                $_POST['description'],
                $_POST['display_order'],
                $_POST['status'],
                $_POST['id']
            ]);
            $_SESSION['success'] = "Category updated successfully!";
            break;

        case 'delete':
            // Check if category has products
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
            $check_stmt->execute([$_GET['id']]);
            $product_count = $check_stmt->fetchColumn();

            if ($product_count > 0) {
                $_SESSION['error'] = "Cannot delete category with products. Please reassign or delete products first.";
            } else {
                $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $_SESSION['success'] = "Category deleted successfully!";
            }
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