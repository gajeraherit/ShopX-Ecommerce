    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>ShopX</h3>
                    <p>Your premium online shopping destination for quality products at great prices.</p>
                </div>

                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="<?php echo SITE_URL; ?>/index.php" class="footer-link">Home</a>
                    <a href="<?php echo SITE_URL; ?>/index.php#products" class="footer-link">Products</a>
                    <a href="<?php echo SITE_URL; ?>/cart.php" class="footer-link">Cart</a>
                    <?php if (is_logged_in()): ?>
                        <a href="<?php echo SITE_URL; ?>/user/orders.php" class="footer-link">My Orders</a>
                    <?php endif; ?>
                </div>

                <div class="footer-section">
                    <h3>Customer Service</h3>
                    <a href="#" class="footer-link">Contact Us</a>
                    <a href="#" class="footer-link">Shipping Info</a>
                    <a href="#" class="footer-link">Returns</a>
                    <a href="#" class="footer-link">FAQ</a>
                </div>

                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <a href="#" class="footer-link">Facebook</a>
                    <a href="#" class="footer-link">Instagram</a>
                    <a href="#" class="footer-link">Twitter</a>
                    <a href="#" class="footer-link">LinkedIn</a>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> ShopX. All rights reserved. Built with ❤️</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/toast.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/cart.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    </body>

    </html>