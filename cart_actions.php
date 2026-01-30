<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = intval($_POST['product_id'] ?? 0);
    $redirect = $_POST['redirect'] ?? 'index.php';

    if ($action === 'add' && $product_id > 0) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $qty = intval($_POST['quantity'] ?? 1);
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }

        header("Location: " . $redirect);
        exit;
    }

    if ($action === 'add_multiple') {
        $raw_ids = $_POST['product_ids'] ?? [];
        $ids = is_array($raw_ids) ? $raw_ids : explode(',', $raw_ids);

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        foreach ($ids as $id) {
            $id = intval($id);
            if ($id > 0) {
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]++;
                } else {
                    $_SESSION['cart'][$id] = 1;
                }
            }
        }
        header("Location: " . $redirect);
        exit;
    }

    if ($action === 'remove' && $product_id > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        header("Location: cart.php");
        exit;
    }

    if ($action === 'update_quantity' && $product_id > 0) {
        $quantity = intval($_POST['quantity'] ?? 1);
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
        header("Location: cart.php");
        exit;
    }
}
header("Location: index.php");
exit;
