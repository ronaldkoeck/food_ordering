<?php
$pageTitle = 'Login';
require_once '../includes/config.php';

if (isLoggedIn()) redirect(SITE_URL . '/pages/dashboard.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_room'] = $user['room_number'];
            
            // Update language preference
            if (!empty($user['preferred_language'])) {
                $_SESSION['lang'] = $user['preferred_language'];
            }
            
            $conn->close();
            
            $redirect = $_GET['redirect'] ?? ($user['role'] === 'admin' ? SITE_URL . '/admin/index.php' : SITE_URL . '/pages/dashboard.php');
            redirect($redirect);
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/main.css">
</head>
<body>


<!-- Language selector on auth page -->
<div style="position:absolute; top:20px; right:20px; z-index:10;">
    <div class="language-selector" style="color:rgba(255,255,255,0.7);">
        <i class="fas fa-globe"></i>
        <select onchange="changeLanguage(this.value)" style="background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.3); color:white; padding:6px 12px; border-radius:8px; cursor:pointer; outline:none; font-size:13px;">
            <option value="en" <?= ($_SESSION['lang']??'en')=='en'?'selected':'' ?>>🇬🇧 English</option>
            <option value="sw" <?= ($_SESSION['lang']??'en')=='sw'?'selected':'' ?>>🇰🇪 Kiswahili</option>
            <option value="fr" <?= ($_SESSION['lang']??'en')=='fr'?'selected':'' ?>>🇫🇷 Français</option>
            <option value="de" <?= ($_SESSION['lang']??'en')=='de'?'selected':'' ?>>🇩🇪 Deutsch</option>
            <option value="zh" <?= ($_SESSION['lang']??'en')=='zh'?'selected':'' ?>>🇨🇳 中文</option>
        </select>
    </div>
</div>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="brand-icon"><i class="fas fa-utensils"></i></div>
            <h1><?= SITE_NAME ?></h1>
            <p><?= t('welcome') ?>! <?= t('login') ?> to continue</p>
        </div>
        
        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <i class="fas fa-info-circle"></i> <?= $_SESSION['flash']['message'] ?>
        </div>
        <?php unset($_SESSION['flash']); endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label class="form-label"><?= t('email') ?></label>
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label" style="display:flex; justify-content:space-between;">
                    <?= t('password') ?>
                    <a href="forgot_password.php" style="font-size:12px; color:var(--primary);">Forgot password?</a>
                </label>
                <div class="input-group" style="position:relative;">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                    <i class="fas fa-eye toggle-password" data-target="passwordInput" style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; color:var(--text-light);"></i>
                </div>
            </div>
            
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:20px;">
                <input type="checkbox" id="remember" name="remember" style="width:16px; height:16px; accent-color:var(--primary);">
                <label for="remember" style="font-size:14px; cursor:pointer;">Remember me</label>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 btn-lg" style="justify-content:center;">
                <i class="fas fa-sign-in-alt"></i> <?= t('login') ?>
            </button>
        </form>
        
        <div class="auth-divider">or demo login</div>
        
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:20px;">
            <button onclick="document.querySelector('[name=email]').value='ronald@hotel.com'; document.querySelector('[name=password]').value='password';" class="btn btn-sm" style="background:var(--bg); border:2px solid var(--border);">
                👤 Customer Demo
            </button>
            <button onclick="document.querySelector('[name=email]').value='admin@hotel.com'; document.querySelector('[name=password]').value='password';" class="btn btn-sm" style="background:var(--bg); border:2px solid var(--border);">
                🔑 Admin Demo
            </button>
        </div>
        
        <p style="text-align:center; font-size:14px; color:var(--text-light);">
            Don't have an account? 
            <a href="register.php" style="color:var(--primary); font-weight:600;"><?= t('register') ?></a>
        </p>
        
        <div style="text-align:center; margin-top:16px;">
            <a href="<?= SITE_URL ?>/index.php" style="font-size:13px; color:var(--text-light);">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>
</div>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<script>
function changeLanguage(lang) {
    const url = new URL(window.location.href);
    url.searchParams.set('lang', lang);
    window.location.href = url.toString();
}
document.querySelector('.toggle-password')?.addEventListener('click', function() {
    const input = document.getElementById(this.dataset.target);
    input.type = input.type === 'password' ? 'text' : 'password';
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});
</script>
</body>
</html>
