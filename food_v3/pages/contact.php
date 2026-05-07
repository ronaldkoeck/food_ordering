<?php
$pageTitle = 'Contact Us';
require_once '../includes/config.php';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In production, send email here
    $success = 'Thank you for your message! We will get back to you within 24 hours.';
}
include '../includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= t('contact') ?></h1>
        <p>We're here to help. Reach out to us anytime.</p>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('home') ?></a><span class="sep">/</span><span><?= t('contact') ?></span></div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <div>
                    <h2 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px;"><?= t('contact_us') ?></h2>
                    <p style="color:var(--text-light);">Have a question, feedback or special request? We'd love to hear from you.</p>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div><h4>Address</h4><p>Meru Town, Meru County, Kenya</p></div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-phone"></i></div>
                    <div><h4>Phone</h4><p>+254 700 000 001<br>+254 700 000 002</p></div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <div><h4>Email</h4><p>info@hotel.com<br>orders@hotel.com</p></div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-icon"><i class="fas fa-clock"></i></div>
                    <div><h4>Hours</h4><p>Open 24 hours, 7 days a week</p></div>
                </div>
                <div>
                    <h4 style="margin-bottom:12px;">Follow Us</h4>
                    <div class="footer-social" style="justify-content:flex-start;">
                        <a href="#" style="background:var(--primary-light);color:var(--primary);"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="background:var(--primary-light);color:var(--primary);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="background:var(--primary-light);color:var(--primary);"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="background:var(--primary-light);color:var(--primary);"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

            <div class="table-card" style="padding:36px;">
                <h3 style="font-family:var(--font-display);font-size:22px;margin-bottom:24px;"><?= t('send_message') ?></h3>
                <?php if($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
                <form method="POST">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group">
                            <label class="form-label"><?= t('full_name') ?></label>
                            <input type="text" name="name" class="form-control" placeholder="Your full name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= t('email') ?></label>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?= t('phone') ?></label>
                        <input type="tel" name="phone" class="form-control" placeholder="+254 7XX XXX XXX">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?= t('subject') ?></label>
                        <select name="subject" class="form-control">
                            <option>Food Order Inquiry</option>
                            <option>Feedback</option>
                            <option>Complaint</option>
                            <option>Special Request</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?= t('your_message') ?></label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg" style="justify-content:center;">
                        <i class="fas fa-paper-plane"></i> <?= t('send_message') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
