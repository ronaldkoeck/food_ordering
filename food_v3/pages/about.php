<?php
$pageTitle = 'About';
require_once '../includes/config.php';
include '../includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= t('about') ?></h1>
        <p>Learn more about our hotel and food ordering system</p>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('home') ?></a><span class="sep">/</span><span><?= t('about') ?></span></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="about-grid">
            <div style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));border-radius:var(--radius-lg);padding:60px 40px;text-align:center;color:white;">
                <div style="font-size:6rem;margin-bottom:20px;">🏨</div>
                <h2 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px;">Premium Hotel Dining</h2>
                <p style="opacity:0.8;line-height:1.8;">Experience the finest Kenyan and international cuisine delivered fresh to your room or table.</p>
                <div style="display:flex;justify-content:center;gap:40px;margin-top:30px;">
                    <div style="text-align:center;"><div style="font-family:var(--font-display);font-size:2rem;font-weight:700;">500+</div><div style="font-size:13px;opacity:0.7;">Happy Guests</div></div>
                    <div style="text-align:center;"><div style="font-family:var(--font-display);font-size:2rem;font-weight:700;">50+</div><div style="font-size:13px;opacity:0.7;">Menu Items</div></div>
                    <div style="text-align:center;"><div style="font-family:var(--font-display);font-size:2rem;font-weight:700;">24/7</div><div style="font-size:13px;opacity:0.7;">Service</div></div>
                </div>
            </div>
            <div class="about-content">
                <h2>About Our Hotel Food Ordering System</h2>
                <p>The Hotel Food Ordering System was developed as a comprehensive solution to modernize hotel dining services. Built for <strong>Meru University of Science and Technology</strong>, this system bridges the gap between hotel guests and kitchen staff.</p>
                <p>Our system provides a seamless digital experience allowing guests to browse menus in their preferred language, place orders, make payments, and track their food delivery in real time — all from their device.</p>
                <p>We support <strong>5 languages</strong>: English, Kiswahili, French, German, and Chinese, ensuring all guests feel at home regardless of their nationality.</p>
                <div style="display:flex;gap:20px;margin-top:24px;">
                    <a href="menu.php" class="btn btn-primary"><i class="fas fa-utensils"></i> View Menu</a>
                    <a href="contact.php" class="btn" style="border:2px solid var(--border);"><i class="fas fa-envelope"></i> Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background:var(--bg);">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Our Values</span>
            <h2>What We Stand For</h2>
            <div class="section-divider"></div>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);">🌍</div>
                <h3>Multilingual</h3>
                <p>Available in 5 languages to serve our diverse international clientele comfortably.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);">🔒</div>
                <h3>Secure & Reliable</h3>
                <p>All transactions are secure. We support Cash, M-Pesa, Card, and Room Charge payments.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#fef3c7,#fde68a);">⚡</div>
                <h3>Fast Service</h3>
                <p>Orders delivered within 30 minutes. Real-time tracking keeps you informed at every step.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#ede9fe,#ddd6fe);">📊</div>
                <h3>Transparent</h3>
                <p>Detailed receipts, order history, and financial reports for complete transparency.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Developer</span>
            <h2>About This Project</h2>
            <div class="section-divider"></div>
        </div>
        <div style="max-width:600px;margin:0 auto;text-align:center;">
            <div style="width:100px;height:100px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:3rem;color:var(--primary);">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3 style="font-family:var(--font-display);font-size:1.6rem;">Ronald Koech</h3>
            <p style="color:var(--primary);font-weight:600;">Reg No: CT203/109355/22</p>
            <p style="color:var(--text-light);margin:8px 0;">Bachelor of Science in Information Technology</p>
            <p style="color:var(--text-light);">Meru University of Science and Technology</p>
            <p style="margin-top:16px;line-height:1.8;">This Hotel Food Ordering System was developed as a final year project, implementing modern web technologies (PHP, MySQL, HTML, CSS, JavaScript) to create a fully functional, multilingual food ordering platform.</p>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
