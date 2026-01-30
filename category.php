<?php
session_start();
require_once 'db.php';

// Get category ID from URL
$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($category_id <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch category details
$cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ? AND status = 'active'");
$cat_stmt->execute([$category_id]);
$category = $cat_stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header('Location: index.php');
    exit;
}

// Fetch all products for this category
$prod_stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND status != 'inactive' ORDER BY id DESC");
$prod_stmt->execute([$category_id]);
$products = $prod_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($category['name']); ?> - My Vitamin Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="media.css" />
</head>

<body>
    <?php include 'header.php'; ?>

    <!-- Breadcrumb -->
    <section class="breadcrumb-section py-3 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="categories.php" class="text-decoration-none">Categories</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Category Header -->
    <section class="category-header py-5 bg-white">
        <div class="container text-center">
            <h1 class="category-title mb-3"><?php echo htmlspecialchars($category['name']); ?></h1>
            <?php if (!empty($category['description'])): ?>
                <p class="text-muted mb-4"><?php echo htmlspecialchars($category['description']); ?></p>
            <?php endif; ?>
            <img src="Images/crive1.png" alt="" class="mx-auto d-block" style="width: 80px;" />
        </div>
    </section>

    <!-- Products Grid -->
    <section class="products-section py-5">
        <div class="container">
            <?php if (count($products) > 0): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <p class="text-muted">Showing <?php echo count($products); ?>
                            product<?php echo count($products) != 1 ? 's' : ''; ?></p>
                    </div>
                </div>

                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                            <div
                                class="product-card h-100 <?php echo ($product['status'] == 'out_of_stock') ? 'out-of-stock' : ''; ?>">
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
                                        <span class="old-price">PKR <?php echo number_format($product['old_price']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="row">
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-muted mb-3 d-block"></i>
                        <h3 class="text-muted">No products found in this category</h3>
                        <p class="text-muted">Please check back later or browse other categories.</p>
                        <a href="categories.php" class="btn btn-primary mt-3">Browse Categories</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'footer.php'; ?>

</body>

</html>