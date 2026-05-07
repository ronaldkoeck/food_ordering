<!-- FOOTER -->
<footer class="site-footer">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <div class="brand-icon"><i class="fas fa-utensils"></i></div>
                        <span><?= SITE_NAME ?></span>
                    </div>
                    <p><?= t('footer_desc') ?></p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <h4><?= t('quick_links') ?></h4>
                    <ul>
                        <li><a href="<?= SITE_URL ?>/index.php"><i class="fas fa-chevron-right"></i> <?= t('home') ?></a></li>
                        <li><a href="<?= SITE_URL ?>/pages/menu.php"><i class="fas fa-chevron-right"></i> <?= t('menu') ?></a></li>
                        <li><a href="<?= SITE_URL ?>/pages/about.php"><i class="fas fa-chevron-right"></i> <?= t('about') ?></a></li>
                        <li><a href="<?= SITE_URL ?>/pages/contact.php"><i class="fas fa-chevron-right"></i> <?= t('contact') ?></a></li>
                        <?php if (isLoggedIn()): ?>
                        <li><a href="<?= SITE_URL ?>/pages/dashboard.php"><i class="fas fa-chevron-right"></i> <?= t('dashboard') ?></a></li>
                        <li><a href="<?= SITE_URL ?>/pages/track_order.php"><i class="fas fa-chevron-right"></i> <?= t('track_order') ?></a></li>
                        <?php else: ?>
                        <li><a href="<?= SITE_URL ?>/pages/login.php"><i class="fas fa-chevron-right"></i> <?= t('login') ?></a></li>
                        <li><a href="<?= SITE_URL ?>/pages/register.php"><i class="fas fa-chevron-right"></i> <?= t('register') ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="footer-contact">
                    <h4><?= t('contact_us') ?></h4>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> Meru, Kenya</li>
                        <li><i class="fas fa-phone"></i> +254 700 000 001</li>
                        <li><i class="fas fa-envelope"></i> info@hotel.com</li>
                        <li><i class="fas fa-clock"></i> Open 24 Hours, 7 Days</li>
                    </ul>
                </div>
                
                <div class="footer-newsletter">
                    <h4>Newsletter</h4>
                    <p>Subscribe for special offers and updates</p>
                    <div class="newsletter-form">
                        <input type="email" placeholder="Enter your email">
                        <button type="button"><i class="fas fa-paper-plane"></i></button>
                    </div>
                    <div class="payment-icons">
                        <span><i class="fas fa-money-bill-wave"></i> Cash</span>
                        <span><i class="fas fa-mobile-alt"></i> M-Pesa</span>
                        <span><i class="fas fa-credit-card"></i> Card</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. <?= t('all_rights') ?>.</p>
            <p>Developed by Ronald Koech| Meru University of Science and Technology</p>
        </div>
    </div>
</footer>

<!-- Back to top button -->
<button class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></button>

<!-- Toast notifications container -->
<div id="toastContainer" class="toast-container"></div>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<?= isset($extraJs) ? $extraJs : '' ?>
</body>
</html>
