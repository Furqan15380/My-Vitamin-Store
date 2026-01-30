<?php
require_once 'db.php';
session_start();

$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                       FROM products p 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       WHERE p.id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: index.php");
    exit();
}

// Fetch 2 related products from the same category for "Frequently Bought Together"
$related_stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? AND status != 'inactive' LIMIT 2");
$related_stmt->execute([$product['category_id'], $product['id']]);
$related_products = $related_stmt->fetchAll();

$img_src = 'Images/placeholder.webp';
if (!empty($product['image'])) {
    if (strpos($product['image'], 'uploads/') === 0 || strpos($product['image'], 'Images/') === 0) {
        $img_src = $product['image'];
    } else {
        $img_src = 'Images/' . $product['image'];
    }
}

$is_out_of_stock = ($product['status'] == 'out_of_stock' || $product['stock'] <= 0);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo htmlspecialchars($product['name']); ?> - My Vitamin Store
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="media.css">
    <style>
        .product-details-section {
            padding: 60px 0;
            background-color: #fff;
        }

        .product-image-container {
            position: relative;
            background-color: #f8f8f8;
            border-radius: 8px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 500px;
        }

        .main-product-img {
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        .stock-badge-large {
            position: absolute;
            top: 20px;
            right: 0;
            background-color: #e52e04;
            color: white;
            padding: 8px 20px;
            font-weight: 600;
            font-size: 0.9rem;
            z-index: 5;
        }

        .product-info-column {
            padding-left: 40px;
        }

        .prod-title {
            font-size: 2rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .prod-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #ffc107;
            margin-bottom: 25px;
        }

        .prod-rating .reviews-text {
            color: #888;
            margin-left: 10px;
            font-size: 0.95rem;
        }

        .price-container {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .old-price-large {
            font-size: 1.5rem;
            color: #999;
            text-decoration: line-through;
        }

        .new-price-large {
            font-size: 1.8rem;
            font-weight: 700;
            color: #e52e04;
        }

        .stock-status-tag {
            background-color: #e52e04;
            color: #fff;
            padding: 4px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 4px;
        }

        .prod-description {
            color: #555;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .read-more-link {
            color: #48AD92;
            text-decoration: none;
            font-weight: 600;
        }

        .pack-size-row {
            margin-bottom: 30px;
            font-size: 1rem;
        }

        .pack-size-label {
            color: #333;
            font-weight: 400;
        }

        .pack-size-value {
            font-weight: 700;
            color: #333;
        }

        .qty-label {
            display: block;
            margin-bottom: 15px;
            font-weight: 500;
            color: #333;
        }

        .qty-selector {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            width: fit-content;
            border-radius: 50px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .qty-btn {
            background: none;
            border: none;
            padding: 10px 20px;
            font-size: 1.2rem;
            color: #666;
            cursor: pointer;
        }

        .qty-input {
            width: 40px;
            text-align: center;
            border: none;
            font-weight: 600;
            outline: none;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 40px;
        }

        .btn-full {
            width: 100%;
            padding: 15px;
            font-weight: 700;
            border-radius: 50px;
            text-transform: uppercase;
            font-size: 1rem;
            border: none;
            transition: 0.3s;
        }

        .btn-out-of-stock {
            background-color: #b2dcd1;
            color: #fff;
            cursor: not-allowed;
        }

        .btn-notify {
            background-color: #000;
            color: #fff;
        }

        .btn-notify:hover {
            background-color: #333;
        }

        .btn-add-to-cart-large {
            background-color: #48AD92;
            color: #fff;
        }

        .btn-add-to-cart-large:hover {
            background-color: #3d937a;
        }

        .info-links {
            display: flex;
            gap: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .info-link {
            color: #333;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .info-link:hover {
            color: #48AD92;
        }

        /* Frequently Bought Together */
        .fbt-section {
            padding: 40px 0;
            border-top: 1px solid #eee;
            margin-top: 40px;
        }

        .fbt-title {
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 30px;
            color: #333;
        }

        .fbt-item-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: #fff;
        }

        .fbt-operator {
            font-size: 1.2rem;
            color: #888;
            margin: 0 10px;
            display: flex;
            align-items: center;
        }

        .fbt-summary {
            background-color: #fcfcfc;
            padding: 20px;
            border-radius: 8px;
        }

        .btn-add-selected {
            background-color: #48AD92;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-add-selected:hover {
            background-color: #3d937a;
            color: white;
        }

        /* Description Accordion */
        .product-extra-tabs {
            margin-top: 40px;
        }

        .extra-tab-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background-color: #f8f8f8;
            cursor: pointer;
            border-radius: 4px;
        }

        .extra-tab-header h3 {
            font-size: 1.1rem;
            margin: 0;
            font-weight: 600;
        }

        .extra-tab-toggle {
            background: #000;
            color: #fff;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 2px;
        }

        .extra-tab-content {
            padding: 30px 20px;
            line-height: 1.8;
            color: #555;
            display: block;
            /* Default open */
        }

        .extra-tab-content ul {
            padding-left: 20px;
            margin-bottom: 25px;
        }

        .extra-tab-content ul li {
            margin-bottom: 10px;
        }

        .advanced-info-title {
            font-weight: 700;
            color: #333;
            margin-top: 30px;
            margin-bottom: 15px;
            display: block;
        }

        @media (max-width: 991px) {
            .product-info-column {
                padding-left: 15px;
                margin-top: 30px;
            }

            .product-image-container {
                min-height: 400px;
            }
        }

        /* Customer Reviews Styles */
        .reviews-section {
            padding: 50px 0;
            border-top: 1px solid #eee;
        }

        .reviews-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .reviews-header h2 {
            font-size: 1.8rem;
            color: #333;
            font-weight: 500;
        }

        .reviews-summary-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 30px 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 30px;
        }

        .rating-overall {
            flex: 1;
            min-width: 200px;
            text-align: center;
        }

        .rating-overall .stars {
            color: #008060;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .rating-overall .rating-text {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 5px;
        }

        .rating-overall .rating-text a {
            color: #008060;
            text-decoration: underline;
        }

        .rating-overall .verified-info {
            font-size: 0.9rem;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .rating-overall .verified-info i {
            color: #008060;
        }

        .rating-bars {
            flex: 1.5;
            min-width: 300px;
            padding: 0 40px;
            border-left: 1px solid #eee;
            border-right: 1px solid #eee;
        }

        .rating-bar-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 5px;
        }

        .rating-bar-item .star-label {
            display: flex;
            color: #008060;
            font-size: 0.9rem;
            width: 80px;
        }

        .rating-bar-item .progress {
            flex-grow: 1;
            height: 12px;
            background-color: #f0f0f0;
            border-radius: 0;
        }

        .rating-bar-item .progress-bar {
            background-color: #008060;
        }

        .rating-bar-item .count {
            width: 30px;
            font-size: 0.9rem;
            color: #888;
            text-align: right;
        }

        .review-actions {
            flex: 1;
            min-width: 200px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .btn-write-review {
            background-color: #008060;
            color: white;
            border: none;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            transition: 0.3s;
        }

        .btn-write-review:hover {
            background-color: #006b50;
            color: white;
        }

        .btn-ask-question {
            background-color: transparent;
            color: #008060;
            border: 2px solid #008060;
            padding: 10px;
            font-weight: 600;
            width: 100%;
            transition: 0.3s;
        }

        .btn-ask-question:hover {
            background-color: #f0f9f7;
        }

        .trust-badges {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .trust-badge-item {
            text-align: center;
        }

        .trust-badge-item img {
            height: 60px;
            margin-bottom: 10px;
        }

        .badge-verified-txt {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            color: #008060;
            font-weight: 500;
        }

        .reviews-filter {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .filter-select {
            border: none;
            font-weight: 500;
            background: transparent;
            color: #008060;
            cursor: pointer;
        }

        .individual-review {
            padding: 30px 0;
            border-bottom: 1px solid #eee;
        }

        .review-star-date {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .review-stars {
            color: #008060;
        }

        .review-date {
            color: #999;
            font-size: 0.9rem;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .reviewer-avatar {
            width: 40px;
            height: 40px;
            background-color: #f0f0f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #888;
        }

        .reviewer-name {
            font-weight: 600;
            color: #333;
        }

        .verified-buyer {
            background-color: #008060;
            color: white;
            padding: 2px 8px;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 2px;
        }

        .review-product-name {
            color: #888;
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .review-content {
            color: #555;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .rating-bars {
                border-left: none;
                border-right: none;
                padding: 20px 0;
            }

            .trust-badges {
                flex-wrap: wrap;
                gap: 20px;
            }
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="product-details-section">
        <div class="container">
            <div class="row">
                <!-- Product Image Column -->
                <div class="col-lg-6">
                    <div class="product-image-container">
                        <?php if ($is_out_of_stock): ?>
                            <div class="stock-badge-large">Out of Stock</div>
                        <?php endif; ?>
                        <img src="<?php echo htmlspecialchars($img_src); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>" class="main-product-img">
                    </div>
                </div>

                <!-- Product Info Column -->
                <div class="col-lg-6">
                    <div class="product-info-column">
                        <h1 class="prod-title">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h1>

                        <div class="prod-rating">
                            <?php
                            $rating = (float) $product['rating'];
                            for ($i = 0; $i < 5; $i++) {
                                echo '<i class="bi bi-star-fill' . ($i < $rating ? '' : ' text-muted') . '"></i>';
                            }
                            ?>
                            <span class="reviews-text">
                                <?php echo $product['reviews_count']; ?> reviews
                            </span>
                        </div>

                        <div class="price-container">
                            <?php if ($product['old_price'] > 0): ?>
                                <span class="old-price-large">PKR
                                    <?php echo number_format($product['old_price']); ?>
                                </span>
                            <?php endif; ?>
                            <span class="new-price-large">PKR
                                <?php echo number_format($product['price']); ?>
                            </span>
                            <?php if ($is_out_of_stock): ?>
                                <span class="stock-status-tag">Out of Stock</span>
                            <?php endif; ?>
                        </div>

                        <div class="prod-description">
                            <p>
                                <?php
                                $desc = htmlspecialchars($product['description']);
                                if (strlen($desc) > 300) {
                                    echo substr($desc, 0, 300) . '... <a href="#detailed-description" class="read-more-link">Read More</a>';
                                } else {
                                    echo $desc;
                                }
                                ?>
                            </p>
                        </div>



                        <div class="purchase-section">
                            <form action="cart_actions.php" method="POST" class="d-flex flex-column gap-3">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                                <div class="d-flex align-items-center gap-3">
                                    <span class="qty-label mb-0">Quantity</span>
                                    <div class="qty-selector">
                                        <input type="number" name="quantity" value="1" min="1"
                                            class="qty-input border rounded p-1 text-center" style="width: 60px;">
                                    </div>
                                </div>

                                <div class="action-buttons">
                                    <?php if ($is_out_of_stock): ?>
                                        <button type="button" class="btn-full btn-out-of-stock" disabled>OUT OF
                                            STOCK</button>
                                        <button type="button" class="btn-full btn-notify">NOTIFY ME WHEN IN STOCK</button>
                                    <?php else: ?>
                                        <button type="submit" class="btn-full btn-add-to-cart-large w-100">ADD TO
                                            CART</button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>

                        <div class="info-links">
                            <a href="#" class="info-link">Shipping</a>
                            <a href="#" class="info-link">Return & Exchange</a>
                            <a href="#" class="info-link">How to Order</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Frequently Bought Together -->
            <?php if (count($related_products) > 0): ?>
                <div class="fbt-section">
                    <h2 class="fbt-title">Frequently Bought Together</h2>
                    <form action="cart_actions.php" method="POST">
                        <input type="hidden" name="action" value="add_multiple">
                        <input type="hidden" name="redirect" value="cart.php">
                        <div class="row align-items-center mb-4">
                            <div class="col-lg-6 d-flex align-items-center">
                                <img src="<?php echo htmlspecialchars($img_src); ?>" class="fbt-item-img" alt="">
                                <?php foreach ($related_products as $rp): ?>
                                    <span class="fbt-operator">+</span>
                                    <?php
                                    $rp_img = 'Images/placeholder.webp';
                                    if (!empty($rp['image'])) {
                                        $rp_img = (strpos($rp['image'], 'uploads/') === 0 || strpos($rp['image'], 'Images/') === 0) ? $rp['image'] : 'Images/' . $rp['image'];
                                    }
                                    ?>
                                    <img src="<?php echo htmlspecialchars($rp_img); ?>" class="fbt-item-img" alt="">
                                <?php endforeach; ?>
                            </div>
                            <div class="col-lg-6 mt-4 mt-lg-0 text-lg-end">
                                <button type="submit" class="btn-add-selected">ADD SELECTED TO CART</button>
                            </div>
                        </div>

                        <div class="fbt-list">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="product_ids[]"
                                    value="<?php echo $product['id']; ?>" checked>
                                <label class="form-check-label small">
                                    <span class="fw-bold"><?php echo htmlspecialchars($product['name']); ?></span>
                                    <span class="ms-2">PKR <?php echo number_format($product['price']); ?></span>
                                </label>
                            </div>
                            <?php foreach ($related_products as $rp): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input fbt-checkbox" type="checkbox" name="product_ids[]"
                                        value="<?php echo $rp['id']; ?>" checked>
                                    <label class="form-check-label small">
                                        <span class="fw-bold"><?php echo htmlspecialchars($rp['name']); ?></span>
                                        <span class="ms-2">PKR <?php echo number_format($rp['price']); ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Detailed Description (Using details/summary for CSS-only accordion) -->
            <details id="detailed-description" class="product-extra-tabs" open>
                <summary class="extra-tab-header list-unstyled" style="list-style: none;">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h3>Description</h3>
                        <div class="extra-tab-toggle"><i class="fas fa-chevron-down"></i></div>
                    </div>
                </summary>
                <div class="extra-tab-content">
                    <?php
                    $long_desc = $product['description'];
                    ?>
                    <ul>
                        <?php
                        $lines = explode("\n", $long_desc);
                        $has_bullets = false;
                        foreach ($lines as $line) {
                            if (trim($line) && (strpos(trim($line), '•') === 0 || strpos(trim($line), '-') === 0)) {
                                echo "<li>" . trim(ltrim(trim($line), '•- ')) . "</li>";
                                $has_bullets = true;
                            }
                        }
                        if (!$has_bullets) {
                            echo "<li>" . nl2br($long_desc) . "</li>";
                        }
                        ?>
                    </ul>

                    <span class="advanced-info-title">Advanced Info</span>
                    <p><?php echo nl2br($long_desc); ?></p>
                </div>
            </details>

            <!-- Customer Reviews Section -->
            <section class="reviews-section">
                <div class="reviews-header">
                    <h2>Customer Reviews</h2>
                </div>

                <div class="reviews-summary-container">
                    <div class="rating-overall">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="rating-text">
                            <a href="#"><?php echo $product['rating']; ?> out of 5</a>
                        </div>
                        <div class="verified-info">
                            Based on <?php echo $product['reviews_count']; ?> reviews
                            <i class="fas fa-check-square"></i>
                        </div>
                    </div>

                    <div class="rating-bars">
                        <?php
                        // Mock ratings breakdown for display
                        $breakdown = [
                            5 => ['percent' => 83, 'count' => 20],
                            4 => ['percent' => 12, 'count' => 3],
                            3 => ['percent' => 4, 'count' => 1],
                            2 => ['percent' => 0, 'count' => 0],
                            1 => ['percent' => 0, 'count' => 0],
                        ];
                        foreach ($breakdown as $star => $data):
                            ?>
                            <div class="rating-bar-item">
                                <div class="star-label">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <i class="fas fa-star<?php echo ($i < $star ? '' : '-o text-muted'); ?>"
                                            style="font-size: 0.7rem;"></i>
                                    <?php endfor; ?>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar"
                                        style="width: <?php echo $data['percent']; ?>%"></div>
                                </div>
                                <div class="count"><?php echo $data['count']; ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="review-actions">
                        <button class="btn-write-review">Write a review</button>
                        <button class="btn-ask-question">Ask a question</button>
                    </div>
                </div>

                <div class="trust-badges">
                    <div class="trust-badge-item">
                        <img src="Images/diamond.svg" alt="Diamond Authenticity">
                        <div class="fw-bold">100.0</div>
                    </div>
                    <div class="trust-badge-item">
                        <img src="Images/silver.svg" alt="Silver Transparency">
                        <div class="fw-bold">92.3</div>
                    </div>
                </div>
                <div class="text-center mb-5">
                    <div class="badge-verified-txt">
                        Verified <i class="fas fa-check-square"></i>
                    </div>
                </div>

                <div class="reviews-filter">
                    <div>
                        <select class="filter-select">
                            <option>Most Recent</option>
                            <option>Highest Rating</option>
                            <option>Lowest Rating</option>
                        </select>
                        <i class="fas fa-chevron-down small" style="color: #008060;"></i>
                    </div>
                </div>

                <div class="reviews-list">
                    <!-- Sample Review 1 -->
                    <div class="individual-review">
                        <div class="review-star-date">
                            <div class="review-stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="review-date">07/11/25</div>
                        </div>
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="reviewer-name">Furqan Ahmad</span>
                            <span class="verified-buyer">Verified</span>
                        </div>
                        <div class="review-product-name">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </div>
                        <div class="review-content">
                            Excellent product! I've been using it for a few weeks now and I can definitely feel the
                            difference. Shipping was also very fast.
                        </div>
                    </div>

                    <!-- Sample Review 2 -->
                    <div class="individual-review">
                        <div class="review-star-date">
                            <div class="review-stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                            </div>
                            <div class="review-date">05/11/25</div>
                        </div>
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="reviewer-name">Farooq Khan</span>
                            <span class="verified-buyer">Verified</span>
                        </div>
                        <div class="review-product-name">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </div>
                        <div class="review-content">
                            Good quality, but I wish the packaging was a bit more eco-friendly. Overall satisfied with
                            the purchase.
                        </div>
                    </div>

                    <!-- Add more sample reviews if needed or fetch from DB -->
                </div>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>