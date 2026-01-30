<?php
require_once 'db.php';

// Fetch all active categories
$cat_stmt = $pdo->query("SELECT * FROM categories WHERE status = 'active' ORDER BY display_order ASC");
$categories = $cat_stmt->fetchAll();

foreach ($categories as $category):
    $category_id = $category['id'];

    // Fetch the 10 most recent products for this category, but sort them so the newest is at the end
    $prod_stmt = $pdo->prepare("SELECT * FROM (SELECT * FROM products WHERE category_id = ? AND status != 'inactive' ORDER BY id DESC LIMIT 10) AS latest_products ORDER BY id ASC");
    $prod_stmt->execute([$category_id]);
    $products = $prod_stmt->fetchAll();

    // Only show the category if it has products
    if (count($products) > 0):
        $carousel_id = "carousel-" . $category_id;
        ?>
        <section class="category-section py-5">
            <!-- Hidden Radios for CSS Carousel -->
            <input type="radio" name="nav-<?php echo $category_id; ?>" id="prev-<?php echo $category_id; ?>"
                class="carousel-radio-prev" checked>
            <input type="radio" name="nav-<?php echo $category_id; ?>" id="next-<?php echo $category_id; ?>"
                class="carousel-radio-next">

            <div class="container position-relative carousel-container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="flex-grow-1 text-center">
                        <h2 class="category-title"><?php echo htmlspecialchars($category['name']); ?></h2>
                        <img src="Images/crive1.png" alt="" class="mx-auto d-block" style="width: 80px;" />
                    </div>
                    <a href="category.php?id=<?php echo $category['id']; ?>" class="view-all-link">View all</a>
                </div>

                <?php if (count($products) > 5): ?>
                    <!-- Carousel Arrows (Labels for Radios) -->
                    <label for="next-<?php echo $category_id; ?>" class="cat-arrow next-arrow">
                        <i class="bi bi-chevron-right"></i>
                    </label>
                    <label for="prev-<?php echo $category_id; ?>" class="cat-arrow prev-arrow">
                        <i class="bi bi-chevron-left"></i>
                    </label>
                <?php endif; ?>

                <div class="product-carousel-viewport">
                    <div class="product-grid-row">
                        <?php foreach ($products as $product): ?>
                            <div class="product-item">
                                <div
                                    class="product-card <?php echo ($product['status'] == 'out_of_stock') ? 'out-of-stock' : ''; ?>">
                                    <?php if ($product['discount'] > 0): ?>
                                        <div class="discount-badge">-<?php echo round($product['discount']); ?>%</div>
                                    <?php endif; ?>

                                    <?php if ($product['status'] == 'out_of_stock'): ?>
                                        <div class="out-of-stock-badge">Out of Stock</div>
                                    <?php endif; ?>

                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="text-decoration-none">
                                        <div class="product-image-wrapper">
                                            <?php
                                            $img_src = 'Images/placeholder.webp';
                                            if (!empty($product['image'])) {
                                                if (strpos($product['image'], 'uploads/') === 0 || strpos($product['image'], 'Images/') === 0) {
                                                    $img_src = $product['image'];
                                                } else {
                                                    $img_src = 'Images/' . $product['image'];
                                                }
                                            }
                                            ?>
                                            <img src="<?php echo htmlspecialchars($img_src); ?>"
                                                alt="<?php echo htmlspecialchars($product['name']); ?>">

                                            <div class="add-to-cart-overlay">
                                                <form action="cart_actions.php" method="POST">
                                                    <input type="hidden" name="action" value="add">
                                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                    <input type="hidden" name="redirect"
                                                        value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                                                    <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="product-title"><?php echo htmlspecialchars($product['name']); ?></div>
                                    </a>

                                    <div class="product-rating">
                                        <?php
                                        $rating = floor($product['rating']);
                                        for ($i = 0; $i < 5; $i++) {
                                            echo '<i class="bi bi-star-fill' . ($i < $rating ? '' : ' text-muted') . '"></i>';
                                        }
                                        ?>
                                        <span class="review-count">(<?php echo $product['reviews_count']; ?>)</span>
                                    </div>

                                    <div class="product-price">
                                        <span class="new-price">PKR <?php echo number_format($product['price']); ?></span>
                                        <?php if ($product['old_price'] > 0): ?>
                                            <span class="old-price">PKR
                                                <?php echo number_format($product['old_price']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    endif;
endforeach;
?>

<style>
    /* Carousel Radio Logic */
    .carousel-radio-prev,
    .carousel-radio-next {
        display: none;
    }

    .product-carousel-viewport {
        overflow: hidden;
        width: 100%;
    }

    .product-grid-row {
        display: flex;
        gap: 20px;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 10px;
    }

    /* Logic to slide the grid: sliding 100% minus the container padding if any */
    .carousel-radio-next:checked~.carousel-container .product-grid-row {
        transform: translateX(calc(-100% - 20px));
    }

    .product-item {
        width: calc(20% - 16px);
        flex: 0 0 calc(20% - 16px);
    }

    @media (max-width: 1200px) {
        .product-item {
            width: calc(33.333% - 14px);
            flex: 0 0 calc(33.333% - 14px);
        }
    }

    @media (max-width: 768px) {
        .product-item {
            width: calc(50% - 10px);
            flex: 0 0 calc(50% - 10px);
        }
    }

    /* Arrows Styling */
    .cat-arrow {
        position: absolute;
        top: 60%;
        transform: translateY(-50%);
        width: 45px;
        height: 45px;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        color: #333;
    }

    .cat-arrow:hover {
        background: #48AD92;
        color: #fff;
        border-color: #48AD92;
        box-shadow: 0 6px 15px rgba(72, 173, 146, 0.3);
    }

    .prev-arrow {
        left: -25px;
        display: none;
    }

    .next-arrow {
        right: -25px;
    }

    /* Arrow visibility based on radio state */
    .carousel-radio-next:checked~.carousel-container .next-arrow {
        display: none;
    }

    .carousel-radio-next:checked~.carousel-container .prev-arrow {
        display: flex;
    }

    .carousel-radio-prev:checked~.carousel-container .prev-arrow {
        display: none;
    }

    .carousel-radio-prev:checked~.carousel-container .next-arrow {
        display: flex;
    }

    .category-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        color: #48AD92;
        margin-bottom: 5px;
    }

    .view-all-link {
        color: #000;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .view-all-link:hover {
        color: #48AD92;
    }
</style>