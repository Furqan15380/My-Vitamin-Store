<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!-- Top Bar -->
<div class="top-bar py-1" style="background-color: #f1f7f6; font-size: 0.85rem; border-bottom: 1px solid #e5ebea;">
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <div class="col-md-4 d-none d-md-block">
                <a href="tel:03400687687" class="text-decoration-none text-dark opacity-75">
                    <i class="bi bi-telephone me-1"></i> 03400687687
                </a>
            </div>
            <div class="col-12 col-md-4 text-center">
                <span class="text-muted">Free shipping all over Pakistan on orders above PKR 2,500</span>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <a href="mailto:contact@myvitaminstore.pk" class="text-decoration-none text-dark opacity-75">
                    <i class="bi bi-envelope me-1"></i> contact@myvitaminstore.pk
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header bg-white py-2 py-lg-3 border-bottom sticky-top">
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <!-- Menu & Logo -->
            <div class="col-2 col-lg-3 d-flex align-items-center gap-3">
                <button class="btn p-0 border-0" type="button">
                    <i class="fa-solid fa-bars fs-4 text-dark"></i>
                </button>
                <a href="index.php" class="text-decoration-none d-none d-lg-flex align-items-center">
                    <span class="logo-text d-flex align-items-baseline">
                        <span style="color: #48ad92; font-size: 1.6rem;">my</span>
                        <span style="color: #00897b; font-size: 1.8rem; font-weight: 700;">vitamin</span>
                        <span style="color: #48ad92; font-size: 1.6rem;">store</span>
                    </span>
                </a>
            </div>

            <!-- Toggle Logo for Mobile -->
            <div class="col-8 d-lg-none d-flex justify-content-center">
                <a href="index.php" class="text-decoration-none d-flex align-items-baseline">
                    <span style="color: #48ad92; font-size: 1.4rem;">my</span>
                    <span style="color: #00897b; font-size: 1.6rem; font-weight: 700;">vitamin</span>
                    <span style="color: #48ad92; font-size: 1.4rem;">store</span>
                </a>
            </div>

            <!-- Search Bar -->
            <div class="col-12 col-lg-5 order-3 order-lg-2 mt-2 mt-lg-0">
                <div class="custom-search-container">
                    <input type="text" placeholder="Search for Products" class="custom-search-input" />
                    <button class="custom-search-button">search</button>
                </div>
            </div>

            <!-- Links & Cart -->
            <div class="col-2 col-lg-4 order-2 order-lg-3">
                <div class="d-flex justify-content-end align-items-center gap-4">
                    <div class="d-none d-lg-flex align-items-center gap-4">
                        <a href="#" class="text-decoration-none text-dark small fw-medium">Sell on MVS</a>
                        <a href="#" class="text-decoration-none text-dark small fw-medium">How to Order</a>
                        <?php if (isset($_SESSION['customer_id'])): ?>
                            <div class="user-wrapper">
                                <a href="#" class="text-decoration-none text-dark small fw-medium">
                                    <i class="bi bi-person me-1"></i>
                                    <?php echo htmlspecialchars(explode(' ', $_SESSION['customer_name'])[0]); ?>
                                </a>
                                <ul class="dropdown-menu shadow-sm border-0 mt-2"
                                    style="border-radius: 10px; font-size: 0.85rem;">
                                    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-person-circle me-2"></i>
                                            Profile</a></li>
                                    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-bag-check me-2"></i> My
                                            Orders</a></li>
                                    <li>
                                        <hr class="dropdown-divider opacity-50">
                                    </li>
                                    <li><a class="dropdown-item py-2 text-danger" href="logout_client.php"><i
                                                class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="login_client.php"
                                class="text-decoration-none text-dark small fw-medium">Login/Register</a>
                        <?php endif; ?>
                    </div>
                    <a href="cart.php" class="text-dark position-relative cart-icon-wrapper">
                        <i class="bi bi-cart3 fs-2"></i>
                        <span id="cart-count"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark"
                            style="font-size: 0.65rem; padding: 0.25em 0.5em;">
                            <?php echo $cart_count; ?>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>