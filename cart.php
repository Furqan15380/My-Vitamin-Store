<?php
session_start();
require_once 'db.php';

$cart_products = [];
$subtotal = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));

    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                           FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           WHERE p.id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $line_total = $product['price'] * $quantity;
        $subtotal += $line_total;

        $cart_products[] = array_merge($product, ['quantity' => $quantity, 'line_total' => $line_total]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - My Vitamin Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="media.css">
    <style>
        .cart-item-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            width: fit-content;
        }

        .quantity-btn {
            background: none;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .quantity-btn:hover {
            background: #f8f9fa;
        }

        .quantity-input {
            width: 40px;
            text-align: center;
            border: none;
            border-left: 1px solid #dee2e6;
            border-right: 1px solid #dee2e6;
            font-size: 0.9rem;
        }

        .btn-remove {
            color: #dc3545;
            background: none;
            border: none;
            padding: 0;
            font-size: 0.85rem;
            text-decoration: underline;
        }

        .summary-card {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
        }

        .checkout-btn {
            background: #48ad92;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: background 0.3s;
        }

        .checkout-btn:hover {
            background: #3d937a;
        }
    </style>
</head>

<body class="bg-light">
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <h2 class="mb-4 fw-bold">Shopping Cart</h2>

        <?php if (empty($cart_products)): ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-cart-x fs-1 text-muted mb-3 d-block"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
                <a href="index.php" class="btn btn-primary mt-3 px-4">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4 py-3">Product</th>
                                            <th class="py-3">Price</th>
                                            <th class="py-3 text-center">Quantity</th>
                                            <th class="py-3">Total</th>
                                            <th class="pe-4 py-3"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart_products as $item): ?>
                                            <tr data-product-id="<?php echo $item['id']; ?>">
                                                <td class="ps-4 py-3">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <?php
                                                        $img_src = 'Images/placeholder.webp';
                                                        if (!empty($item['image'])) {
                                                            if (strpos($item['image'], 'uploads/') === 0 || strpos($item['image'], 'Images/') === 0) {
                                                                $img_src = $item['image'];
                                                            } else {
                                                                $img_src = 'Images/' . $item['image'];
                                                            }
                                                        }
                                                        ?>
                                                        <img src="<?php echo htmlspecialchars($img_src); ?>"
                                                            class="cart-item-img" alt="">
                                                        <div>
                                                            <h6 class="mb-0 fw-semibold text-truncate"
                                                                style="max-width: 200px;">
                                                                <?php echo htmlspecialchars($item['name']); ?>
                                                            </h6>
                                                            <span class="text-muted small">Category:
                                                                <?php echo htmlspecialchars($item['category_name'] ?? 'General'); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td data-label="Price">PKR
                                                    <?php echo number_format($item['price']); ?>
                                                </td>
                                                <td data-label="Quantity">
                                                    <div class="d-flex justify-content-center">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <!-- Decrease Form -->
                                                            <form action="cart_actions.php" method="POST"
                                                                style="display:inline;">
                                                                <input type="hidden" name="action" value="update_quantity">
                                                                <input type="hidden" name="product_id"
                                                                    value="<?php echo $item['id']; ?>">
                                                                <input type="hidden" name="quantity"
                                                                    value="<?php echo max(0, $item['quantity'] - 1); ?>">
                                                                <button type="submit" class="quantity-btn">-</button>
                                                            </form>

                                                            <input type="text" class="quantity-input"
                                                                value="<?php echo $item['quantity']; ?>" readonly>

                                                            <!-- Increase Form -->
                                                            <form action="cart_actions.php" method="POST"
                                                                style="display:inline;">
                                                                <input type="hidden" name="action" value="update_quantity">
                                                                <input type="hidden" name="product_id"
                                                                    value="<?php echo $item['id']; ?>">
                                                                <input type="hidden" name="quantity"
                                                                    value="<?php echo $item['quantity'] + 1; ?>">
                                                                <button type="submit" class="quantity-btn">+</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td data-label="Total" class="fw-semibold">PKR
                                                    <?php echo number_format($item['line_total']); ?>
                                                </td>
                                                <td class="pe-4 text-end">
                                                    <form action="cart_actions.php" method="POST">
                                                        <input type="hidden" name="action" value="remove">
                                                        <input type="hidden" name="product_id"
                                                            value="<?php echo $item['id']; ?>">
                                                        <button type="submit" class="btn-remove">Remove</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="col-lg-4">
                    <div class="card summary-card p-4 sticky-top" style="top: 100px;">
                        <h5 class="mb-4 fw-bold">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-semibold">PKR
                                <?php echo number_format($subtotal); ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success small fw-medium">
                                <?php echo $subtotal > 2500 ? 'FREE' : 'Calculated at checkout'; ?>
                            </span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4 mt-2">
                            <span class="h5 mb-0 fw-bold">Total</span>
                            <span class="h5 mb-0 fw-bold text-teal" style="color: #48ad92;">PKR
                                <?php echo number_format($subtotal); ?>
                            </span>
                        </div>
                        <?php if (isset($_GET['checkout']) && $_GET['checkout'] == 'pending'): ?>
                            <div class="alert alert-info py-2 small mb-3">Checkout process is coming soon!</div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['customer_id'])): ?>
                            <a href="cart.php?checkout=pending" class="checkout-btn mb-3 text-white text-center text-decoration-none d-block pt-3">PROCEED TO CHECKOUT</a>
                        <?php else: ?>
                            <a href="login_client.php?redirect=cart.php"
                                class="checkout-btn mb-3 text-white text-center text-decoration-none d-block pt-3">LOGIN TO
                                CHECKOUT</a>
                        <?php endif; ?>
                        <p class="text-muted small text-center mb-0">
                            Secure payment options available
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>

</body>

</html>