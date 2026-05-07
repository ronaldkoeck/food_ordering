<?php
$pageTitle = 'Register';
require_once '../includes/config.php';

if (isLoggedIn()) redirect(SITE_URL . '/pages/dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $roomNumber = sanitize($_POST['room_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($fullName) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $conn = getDBConnection();
        $checkEmail = $conn->query("SELECT id FROM users WHERE email = '$email'");
        
        if ($checkEmail->num_rows > 0) {
            $error = 'This email is already registered. Please login.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO users (full_name, email, phone, password, room_number) VALUES ('$fullName', '$email', '$phone', '$hashedPassword', '$roomNumber')");
            
            $userId = $conn->insert_id;
            $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ('$userId', 'Welcome to Hotel Food Ordering!', 'Thank you for registering. Browse our menu and place your first order!', 'system')");
            $conn->close();
            
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Registration successful! Please login to continue.'];
            redirect(SITE_URL . '/pages/login.php');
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
    <title>Register - <?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/main.css">
</head>
<body>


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
    <div class="auth-card" style="max-width:560px;">
        <div class="auth-logo">
            <div class="brand-icon"><i class="fas fa-utensils"></i></div>
            <h1>Create Account</h1>
            <p>Join us for an amazing dining experience</p>
        </div>
        
        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group">
                    <label class="form-label"><?= t('full_name') ?> *</label>
                    <div class="input-group">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="full_name" class="form-control" placeholder="John Doe" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label"><?= t('phone') ?></label>
                    <div class="input-group">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="tel" name="phone" class="form-control" placeholder="+254 7XX XXX XXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label"><?= t('email') ?> *</label>
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label"><?= t('room_number') ?></label>
                <div class="input-group">
                    <i class="fas fa-door-open input-icon"></i>
                    <input type="text" name="room_number" class="form-control" placeholder="e.g., 204 (optional)" value="<?= htmlspecialchars($_POST['room_number'] ?? '') ?>">
                </div>
            </div>
            
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group">
                    <label class="form-label"><?= t('password') ?> *</label>
                    <div class="input-group" style="position:relative;">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" id="pwd" class="form-control" placeholder="Min 6 chars" required>
                        <i class="fas fa-eye" id="togglePwd" style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; color:var(--text-light);"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label"><?= t('confirm_password') ?> *</label>
                    <div class="input-group">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                    </div>
                </div>
            </div>
            
            <div style="display:flex; gap:8px; align-items:flex-start; margin-bottom:20px;">
                <input type="checkbox" id="terms" required style="width:16px; height:16px; margin-top:3px; accent-color:var(--primary);">
                <label for="terms" style="font-size:13px; cursor:pointer; color:var(--text-light);">
                    I agree to the <a href="#" style="color:var(--primary);">Terms of Service</a> and <a href="#" style="color:var(--primary);">Privacy Policy</a>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 btn-lg" style="justify-content:center;">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <p style="text-align:center; margin-top:20px; font-size:14px; color:var(--text-light);">
            Already have an account? 
            <a href="login.php" style="color:var(--primary); font-weight:600;"><?= t('login') ?></a>
        </p>
        
        <div style="text-align:center; margin-top:12px;">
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
document.getElementById('togglePwd')?.addEventListener('click', function() {
    const input = document.getElementById('pwd');
    input.type = input.type === 'password' ? 'text' : 'password';
    this.classList.toggle('fa-eye');
    this.classList.toggle('fa-eye-slash');
});
</script>
</body>
</html>
