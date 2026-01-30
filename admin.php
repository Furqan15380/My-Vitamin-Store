<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

// Pagination Logic
$limit = 6;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1)
    $page = 1;
$offset = ($page - 1) * $limit;

// Fetch total products for pagination
$total_stmt = $pdo->query("SELECT COUNT(*) FROM products");
$totalProducts = $total_stmt->fetchColumn();
$totalPages = ceil($totalProducts / $limit);

// Fetch products for current page with category names
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id ASC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

// Get some stats
// $totalProducts is already fetched above for pagination
$totalStock = 0;
foreach ($products as $p) {
    $totalStock += $p['stock'];
}

// Handle Add/Edit view state
$view = isset($_GET['view']) ? $_GET['view'] : 'list';
$editProduct = null;
if ($view == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$_GET['id']]);
    $editProduct = $stmt->fetch();
}

// Hardcoded categories for dropdowns
$categories = ["New Items", "Special Offers", "Top Sellers"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MyVitaminStore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Show modal when view is add or edit */
        <?php if ($view == 'add' || ($view == 'edit' && $editProduct)): ?>
            .modal {
                display: flex !important;
            }

        <?php endif; ?>
    </style>
</head>

<body class="admin-body">

    <div class="sidebar">
        <div class="logo">
            <img src="Images/MVS-Logo-White.webp" alt="MVS Admin" class="admin-logo">
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="admin.php" class="nav-link active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin.php#products-section" class="nav-link">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user.php" class="nav-link">
                    <i class="fas fa-user-shield"></i>
                    <span>Admin Profile</span>
                </a>
            </li>
        </ul>
        <div class="nav-footer">
            <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Product Management</h1>
            <div class="user-wrapper">
                <div class="user-profile">
                    <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?></div>
                    <i class="fas fa-chevron-down" style="font-size: 0.8rem; color: var(--text-muted);"></i>
                </div>
                <div class="dropdown-menu">
                    <a href="user.php" class="dropdown-item">
                        <i class="fas fa-user-circle"></i> Admin Details
                    </a>
                    <hr style="border: none; border-top: 1px solid var(--border);">
                    <a href="logout.php" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <?php if (isset($_GET['success'])): ?>
            <div id="alert"
                style="padding: 1rem; margin-bottom: 1.5rem; border-radius: 8px; background-color: #d1fae5; color: #065f46; border: 1px solid #10b981; display: flex; justify-content: space-between; align-items: center;">
                <span>
                    <i class="fas fa-check-circle"></i>
                    <?php
                    if ($_GET['success'] == 'added')
                        echo "Product added successfully!";
                    if ($_GET['success'] == 'updated')
                        echo "Product updated successfully!";
                    if ($_GET['success'] == 'deleted')
                        echo "Product deleted successfully!";
                    ?>
                </span>
                <a href="admin.php"
                    style="text-decoration: none; font-size: 1.2rem; cursor: pointer; color: #065f46;">&times;</a>
            </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Products</h3>
                    <p><?php echo $totalProducts; ?></p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Stock</h3>
                    <p><?php echo $totalStock; ?></p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-orange">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-info">
                    <h3>Inventory Value</h3>
                    <p>$<?php
                    $totalValue = 0;
                    foreach ($products as $p)
                        $totalValue += $p['price'] * $p['stock'];
                    echo number_format($totalValue, 2);
                    ?></p>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div id="products-section" class="table-container">
            <div class="table-header">
                <h2>All Products</h2>
                <a href="admin.php?view=add" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Product
                </a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Discount (%)</th>
                        <th>Stock</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem;">No products found. Add your first
                                product!</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="<?php echo $product['image'] ? $product['image'] : 'https://via.placeholder.com/48'; ?>"
                                            alt="" class="product-img">
                                        <div>
                                            <div style="font-weight: 600;"><?php echo htmlspecialchars($product['name']); ?>
                                            </div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted);">
                                                <?php echo substr(htmlspecialchars($product['description']), 0, 30) . '...'; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                                <td>$<?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo $product['discount'] ? (float) $product['discount'] . '%' : '0%'; ?></td>
                                <td>
                                    <?php if ($product['stock'] > 10): ?>
                                        <span class="badge badge-success"><?php echo $product['stock']; ?> In Stock</span>
                                    <?php elseif ($product['stock'] > 0): ?>
                                        <span class="badge badge-warning"><?php echo $product['stock']; ?> Low</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="admin.php?view=edit&id=<?php echo $product['id']; ?>" class=" btn btn-edit
                                        btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="actions.php?action=delete&id=<?php echo $product['id']; ?>"
                                            class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination-container"
                    style="padding: 1.5rem; display: flex; justify-content: center; gap: 8px; border-top: 1px solid var(--border);">
                    <?php if ($page > 1): ?>
                        <a href="admin.php?page=<?php echo $page - 1; ?>#products-section" class="btn btn-outline btn-sm">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>

                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($totalPages, $page + 2);

                    for ($i = $start_page; $i <= $end_page; $i++): ?>
                        <a href="admin.php?page=<?php echo $i; ?>#products-section"
                            class="btn <?php echo ($i == $page) ? 'btn-primary' : 'btn-outline'; ?> btn-sm">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="admin.php?page=<?php echo $page + 1; ?>#products-section" class="btn btn-outline btn-sm">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Product</h2>
                <a href="admin.php" class="close-modal" style="text-decoration: none;">&times;</a>
            </div>
            <form action="actions.php?action=add" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Omega-3 Fish Oil">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" placeholder="Product details..."></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" class="form-control" required placeholder="0">
                    </div>
                </div>
                <div class="form-group">
                    <label>Discount (%)</label>
                    <input type="number" step="0.01" name="discount" class="form-control" placeholder="0.00">
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>">
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                    <a href="admin.php" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <?php if ($editProduct): ?>
        <div id="editModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Product</h2>
                    <a href="admin.php" class="close-modal" style="text-decoration: none;">&times;</a>
                </div>
                <form action="actions.php?action=edit" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($editProduct['name']); ?>"
                            class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description"
                            class="form-control"><?php echo htmlspecialchars($editProduct['description']); ?></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Price ($)</label>
                            <input type="number" step="0.01" name="price" value="<?php echo $editProduct['price']; ?>"
                                class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Stock</label>
                            <input type="number" name="stock" value="<?php echo $editProduct['stock']; ?>"
                                class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Discount (%)</label>
                        <input type="number" step="0.01" name="discount" value="<?php echo $editProduct['discount']; ?>"
                            class="form-control" placeholder="0.00">
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <?php
                                // Fetch the ID for pre-selection based on name
                                $cat_check = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
                                $cat_check->execute([$cat]);
                                $cat_id = $cat_check->fetchColumn();
                                $selected = ($editProduct['category_id'] == $cat_id) ? 'selected' : '';
                                ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Product Image (Leave blank to keep current)</label>
                        <div style="margin-bottom: 0.5rem;">
                            <img src="<?php echo $editProduct['image'] ? $editProduct['image'] : 'https://via.placeholder.com/48'; ?>"
                                style="width: 48px; border-radius: 4px;">
                        </div>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                        <a href="admin.php" class="btn btn-outline">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>


</body>

</html>