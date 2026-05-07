<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?><?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/main.css">
    <?= isset($extraCss) ? $extraCss : '' ?>
</head>
<body>
<input type="hidden" id="siteUrl" value="<?= SITE_URL ?>">
<div class="top-bar">
    <div class="container">
        <div class="top-bar-left">
            <span><i class="fas fa-phone"></i> +254 700 000 001</span>
            <span><i class="fas fa-envelope"></i> info@hotel.com</span>
            <span><i class="fas fa-clock"></i> Open 24/7</span>
        </div>
        <div class="top-bar-right">
            <div style="display:flex;align-items:center;gap:8px;">
                <i class="fas fa-globe" style="color:#fff;font-size:14px;"></i>
                <span style="color:#fff;font-size:12px;font-weight:600;">Translate:</span>
                <div id="google_translate_element"></div>
            </div>
        </div>
    </div>
</div>
<nav class="navbar" id="mainNav">
    <div class="container">
        <a href="<?= SITE_URL ?>/index.php" class="nav-brand">
            <div class="brand-icon"><i class="fas fa-utensils"></i></div>
            <span><?= SITE_NAME ?></span>
        </a>
        <button class="nav-toggle" id="navToggle"><span></span><span></span><span></span></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="<?= SITE_URL ?>/index.php" class="<?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>"><?= t('home') ?></a></li>
            <li><a href="<?= SITE_URL ?>/pages/menu.php" class="<?= basename($_SERVER['PHP_SELF'])=='menu.php'?'active':'' ?>"><?= t('menu') ?></a></li>
            <li><a href="<?= SITE_URL ?>/pages/about.php" class="<?= basename($_SERVER['PHP_SELF'])=='about.php'?'active':'' ?>"><?= t('about') ?></a></li>
            <li><a href="<?= SITE_URL ?>/pages/contact.php" class="<?= basename($_SERVER['PHP_SELF'])=='contact.php'?'active':'' ?>"><?= t('contact') ?></a></li>
            <li><a href="<?= SITE_URL ?>/pages/admin_login.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_login.php'?'active':'' ?>" style="color:var(--gold)!important;font-weight:700;"><i class="fas fa-shield-alt"></i> Admin Panel</a></li>
            <li>
                <a href="<?= SITE_URL ?>/pages/cart.php" class="cart-link <?= basename($_SERVER['PHP_SELF'])=='cart.php'?'active':'' ?>">
                    <i class="fas fa-shopping-cart"></i> <?= t('cart') ?>
                    <?php $cartCount = getCartCount(); if ($cartCount > 0): ?><span class="cart-badge"><?= $cartCount ?></span><?php endif; ?>
                </a>
            </li>
            <?php if (isLoggedIn()): ?>
            <li><a href="<?= SITE_URL ?>/pages/track_order.php"><?= t('track_order') ?></a></li>
            <li class="nav-dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="fas fa-user-circle"></i> <?= t('profile') ?>
                    <?php $unread = getUnreadNotifications($_SESSION['user_id']); if ($unread > 0): ?><span class="notif-badge"><?= $unread ?></span><?php endif; ?>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="<?= SITE_URL ?>/pages/dashboard.php"><i class="fas fa-tachometer-alt"></i> <?= t('dashboard') ?></a></li>
                    <li><a href="<?= SITE_URL ?>/pages/my_orders.php"><i class="fas fa-list"></i> <?= t('my_orders') ?></a></li>
                    <li><a href="<?= SITE_URL ?>/pages/notifications.php"><i class="fas fa-bell"></i> <?= t('notifications') ?><?= $unread>0?" ($unread)":'' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/pages/profile.php"><i class="fas fa-cog"></i> <?= t('settings') ?></a></li>
                    <li class="divider"></li>
                    <li><a href="<?= SITE_URL ?>/pages/logout.php"><i class="fas fa-sign-out-alt"></i> <?= t('logout') ?></a></li>
                </ul>
            </li>
            <?php else: ?>
            <li><a href="<?= SITE_URL ?>/pages/login.php" class="btn-nav-login"><?= t('login') ?></a></li>
            <li><a href="<?= SITE_URL ?>/pages/register.php" class="btn-nav-register"><?= t('register') ?></a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<style>
/* ── Google Translate Styling ── */
#google_translate_element {
    display: inline-flex !important;
    align-items: center !important;
    visibility: visible !important;
    opacity: 1 !important;
}
#google_translate_element .goog-te-gadget {
    font-size: 13px !important;
    color: #fff !important;
    font-family: 'DM Sans', sans-serif !important;
}
#google_translate_element .goog-te-gadget-simple {
    background: #ffffff !important;
    border: 2px solid #16a34a !important;
    border-radius: 8px !important;
    padding: 6px 12px !important;
    display: inline-flex !important;
    align-items: center !important;
    cursor: pointer !important;
}
#google_translate_element .goog-te-gadget-simple .goog-te-menu-value {
    color: #1a1a1a !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    font-family: 'DM Sans', sans-serif !important;
}
#google_translate_element .goog-te-gadget-simple .goog-te-menu-value span {
    color: #1a1a1a !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    border: none !important;
}
#google_translate_element .goog-te-gadget-simple img {
    display: none !important;
}
#google_translate_element .goog-te-gadget > span > a {
    display: none !important;
}
/* Hide Google Translate banner/bar */
.goog-te-banner-frame { display:none !important; }
body { top: 0 !important; }
.skiptranslate > font { display:none !important; }
iframe.goog-te-menu-frame { box-shadow: 0 8px 32px rgba(0,0,0,.2) !important; }
</style>

<script type="text/javascript">
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,sw,fr,de,zh-CN,ar,es,pt,hi,it',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false,
        multilanguagePage: true
    }, 'google_translate_element');
}
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>