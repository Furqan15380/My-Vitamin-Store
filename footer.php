<footer class="main-footer">
    <!-- Service Highlights -->
    <div class="service-highlights py-5 mt-5 border-top bg-white">
        <div class="container">
            <div class="row text-center text-md-start align-items-center">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div
                        class="d-flex align-items-center justify-content-center justify-content-md-start gap-3 ps-lg-5">
                        <img src="Images/payment.png" alt="Payment" width="55">
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">Payment Options</h6>
                            <p class="text-muted small mb-0">COD, Bank Transfer and Credit Card</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                        <img src="Images/delivery.png" alt="Delivery" width="55">
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">Free Delivery</h6>
                            <p class="text-muted small mb-0">On order above PKR 2500</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div
                        class="d-flex align-items-center justify-content-center justify-content-md-start gap-3 pe-lg-5">
                        <img src="Images/return.png" alt="Return" width="55">
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">Free Return & Exchange</h6>
                            <p class="text-muted small mb-0">Within 7 days</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Black Footer -->
    <div class="footer-dark bg-black text-white py-5">
        <div class="container-fluid px-5">
            <div class="row g-4 justify-content-between">
                <!-- Column 1 -->
                <div class="col-md-3 ps-lg-5">
                    <h5 class="footer-heading mb-4 fw-bold">Help & Support</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#">Sell on MVS</a></li>
                        <li><a href="#">How to Order</a></li>
                        <li><a href="#">Exchange & Return Policy</a></li>
                        <li><a href="#">Free Shipping</a></li>
                        <li><a href="#">Payment Options</a></li>
                        <?php if (isset($_SESSION['customer_id'])): ?>
                            <li><a href="logout_client.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="login_client.php">Login/Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Column 2 -->
                <div class="col-md-3">
                    <h5 class="footer-heading mb-4 fw-bold">My Vitamin Store</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Locations</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Column 3 -->
                <div class="col-md-4 text-center pe-lg-5">
                    <h5 class="footer-heading mb-4 fw-bold">Get in Touch</h5>
                    <div class="footer-logo mb-3">
                        <img src="Images/MVS-Logo-White.webp" alt="Logo" height="80">
                    </div>
                    <p class="footer-desc mx-auto opacity-75 small" style="max-width: 350px; line-height: 1.6;">
                        My Vitamin Store is a retailer dedicated to inspiring customers through unique products.
                    </p>
                    <div class="social-links d-flex justify-content-center gap-4 mt-4">
                        <a href="#" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom bg-black border-top border-secondary py-3 text-center">
        <p class="mb-0 small text-white">
            Copyright © 2026, <span class="fw-bold">My Vitamin Store</span> All rights reserved.
        </p>
    </div>
</footer>

<!-- Chat Widget (Floating) -->
<div class="chat-widget position-fixed bottom-0 end-0 m-4">
    <a href="mailto:contact@myvitaminstore.pk"
        class="btn btn-teal rounded-pill d-flex align-items-center gap-2 px-4 py-2 shadow-lg text-decoration-none"
        style="background-color: #48ad92; color: white;">
        <i class="bi bi-chat-dots-fill fs-5"></i>
        <span class="fw-bold">Chat</span>
    </a>
</div>