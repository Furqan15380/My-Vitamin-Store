<?php
session_start();
require_once 'db.php';

// Fetch all active categories with products
$categories_query = "SELECT * FROM categories WHERE status = 'active' ORDER BY display_order ASC, name ASC";
$categories_stmt = $pdo->query($categories_query);
$categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Products by Category - My Vitamin Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="media.css" />
</head>

<body>
    <!-- Top Bar -->
    <div class="top-bar bg-light border-bottom">
        <div class="container-fluid px-4">
            <div class="row align-items-center py-1">
                <div class="col-md-3 d-none d-md-block text-md-start">
                    <a href="tel:03400687687" class="text-decoration-none text-dark small">
                        <i class="bi bi-telephone"></i> 03400687687
                    </a>
                </div>
                <div class="col-12 col-md-6 text-center">
                    <span class="text-muted small">
                        Free shipping all over Pakistan on orders above PKR 2,500
                    </span>
                </div>
                <div class="col-md-3 text-end d-none d-md-block">
                    <a href="#" class="text-decoration-none text-dark small">
                        contact@myvitaminstore.pk
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="main-header bg-white shadow-sm">
        <div class="container-fluid px-4">
            <div class="row align-items-center py-2 py-lg-3 header-main-row">
                <div class="col-3 col-lg-3 d-flex align-items-center gap-3">
                    <a href="categories.php" class="navbar-brand d-flex align-items-center">
                        <span class="logo-text">
                            <span style="color: #48ad92" class="fs-4 fs-lg-3">my</span>
                            <span style="color: #00897b" class="fw-bolder fs-3 fs-lg-2">vitamin</span>
                            <span style="color: #48ad92" class="fs-4 fs-lg-3">store</span>
                        </span>
                    </a>
                </div>
                <div class="col-6 col-lg-6">
                    <div class="custom-search-container mx-auto" style="max-width: 600px">
                        <input type="text" placeholder="Search for Products" class="custom-search-input" />
                        <button class="custom-search-button">search</button>
                    </div>
                </div>
                <div class="col-3 col-lg-3">
                    <div class="d-flex justify-content-end align-items-center">
                        <a href="cart.php" class="text-dark position-relative cart-icon-wrapper">
                            <i class="bi bi-cart3 fs-2"></i>
                            <span id="cart-count"
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">
                                <?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Categories and Products Section -->
    <div class="container my-5">
        <h1 class="text-center mb-5">Shop by Category</h1>

        <?php foreach ($categories as $category): ?>
            <?php
            // Fetch products for this category
            $products_query = "SELECT * FROM products WHERE category_id = ? AND status = 'active' ORDER BY id ASC";
            $products_stmt = $pdo->prepare($products_query);
            $products_stmt->execute([$category['id']]);
            $products = $products_stmt->fetchAll(PDO::FETCH_ASSOC);

            // Skip category if no products
            if (empty($products))
                continue;
            ?>

            <section class="mb-5 py-5 <?php echo $category['id'] % 2 == 0 ? 'bg-white' : ''; ?>">
                <div class="container">
                    <div class="special-offers-header text-center">
                        <div>
                            <h2 class="special-offers-title">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </h2>
                            <?php if ($category['description']): ?>
                                <p class="text-muted">
                                    <?php echo htmlspecialchars($category['description']); ?>
                                </p>
                            <?php endif; ?>
                            <div class="divider-container mb-0">
                                <img src="Images/crive1.png" alt="Divider" class="wavy-divider" />
                            </div>
                        </div>
                        <a href="category.php?id=<?php echo $category['id']; ?>" class="view-all-link">View all</a>
                    </div>

                    <div class="product-slider-container position-relative mt-4">
                        <div class="row g-4">
                            <?php foreach ($products as $product): ?>
                                <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                                    <div class="product-card h-100">
                                        <?php if ($product['discount'] > 0): ?>
                                            <div class="discount-badge">-
                                                <?php echo $product['discount']; ?>%
                                            </div>
                                        <?php endif; ?>

                                        <div
                                            class="product-image-wrapper <?php echo $product['status'] == 'out_of_stock' ? 'is-out-of-stock' : ''; ?>">
                                            <?php if ($product['status'] == 'out_of_stock'): ?>
                                                <div class="out-of-stock-overlay">
                                                    <span class="out-of-stock-label">Out of Stock</span>
                                                </div>
                                            <?php else: ?>
                                                <div class="add-to-cart-overlay">
                                                    <form action="cart_actions.php" method="POST">
                                                        <input type="hidden" name="action" value="add">
                                                        <input type="hidden" name="product_id"
                                                            value="<?php echo $product['id']; ?>">
                                                        <input type="hidden" name="redirect"
                                                            value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                                                        <button type="submit" class="add-to-cart-btn btn-add-cart">Add to
                                                            cart</button>
                                                    </form>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($product['image']): ?>
                                                <img src="Images/<?php echo htmlspecialchars($product['image']); ?>"
                                                    alt="<?php echo htmlspecialchars($product['name']); ?>" />
                                            <?php else: ?>
                                                <img src="Images/placeholder.png" alt="No Image" />
                                            <?php endif; ?>
                                        </div>

                                        <h3 class="product-title">
                                            <?php echo htmlspecialchars($product['name']); ?>
                                        </h3>

                                        <div class="product-rating">
                                            <?php
                                            $rating = $product['rating'];
                                            $full_stars = floor($rating);
                                            $half_star = ($rating - $full_stars) >= 0.5;

                                            for ($i = 0; $i < $full_stars; $i++): ?>
                                                <i class="bi bi-star-fill"></i>
                                            <?php endfor;

                                            if ($half_star): ?>
                                                <i class="bi bi-star-half"></i>
                                            <?php endif;

                                            $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);
                                            for ($i = 0; $i < $empty_stars; $i++): ?>
                                                <i class="bi bi-star"></i>
                                            <?php endfor; ?>

                                            <span class="review-count">
                                                <?php echo $product['reviews_count']; ?> reviews
                                            </span>
                                        </div>

                                        <div class="product-price">
                                            <?php if ($product['old_price']): ?>
                                                <span class="old-price">PKR
                                                    <?php echo number_format($product['old_price'], 0); ?>
                                                </span>
                                            <?php endif; ?>
                                            <span class="new-price">PKR
                                                <?php echo number_format($product['price'], 0); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">About My Vitamin Store</h5>
                    <p class="text-white-50">Your trusted source for health supplements and wellness products in
                        Pakistan.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="categories.php" class="text-white-50 text-decoration-none">Categories</a></li>
                        <li><a href="#" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Contact Info</h5>
                    <p class="text-white-50">Phone: 03400687687</p>
                    <p class="text-white-50">Email: contact@myvitaminstore.pk</p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-white-50">
                <p>&copy; 2026 My Vitamin Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>

</html>