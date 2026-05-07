<?php
$pageTitle = 'Profile';
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/login.php');
$conn = getDBConnection();
$userId = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$userId")->fetch_assoc();
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $roomNumber = sanitize($_POST['room_number'] ?? '');
    $lang = sanitize($_POST['preferred_language'] ?? 'en');
    
    if (isset($_POST['update_profile'])) {
        $conn->query("UPDATE users SET full_name='$fullName', phone='$phone', room_number='$roomNumber', preferred_language='$lang' WHERE id=$userId");
        $_SESSION['user_name'] = $fullName;
        $_SESSION['lang'] = $lang;
        $user['full_name'] = $fullName;
        $success = 'Profile updated successfully!';
    }
    
    if (isset($_POST['change_password'])) {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (!password_verify($current, $user['password'])) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $error = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $error = 'New passwords do not match.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$hash' WHERE id=$userId");
            $success = 'Password changed successfully!';
        }
    }
    $user = $conn->query("SELECT * FROM users WHERE id=$userId")->fetch_assoc();
}
$conn->close();
include '../includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= t('profile') ?></h1>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('home') ?></a><span class="sep">/</span><span><?= t('profile') ?></span></div>
    </div>
</div>
<section class="section">
    <div class="container" style="max-width:700px;">
        <?php if($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>

        <!-- Profile Info -->
        <div class="table-card" style="margin-bottom:24px;">
            <div class="table-header"><h3>Profile Information</h3></div>
            <div style="padding:24px;">
                <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;">
                    <div style="width:80px;height:80px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:2.5rem;color:var(--primary);">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <h3 style="font-family:var(--font-display);"><?= htmlspecialchars($user['full_name']) ?></h3>
                        <p style="color:var(--text-light);"><?= htmlspecialchars($user['email']) ?></p>
                        <p style="color:var(--text-light);font-size:13px;">Member since <?= date('M Y', strtotime($user['created_at'])) ?></p>
                    </div>
                </div>
                <form method="POST">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group">
                            <label class="form-label"><?= t('full_name') ?></label>
                            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= t('phone') ?></label>
                            <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= t('room_number') ?></label>
                            <input type="text" name="room_number" class="form-control" value="<?= htmlspecialchars($user['room_number'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><?= t('language') ?></label>
                            <select name="preferred_language" class="form-control">
                                <option value="en" <?= $user['preferred_language']==='en'?'selected':'' ?>>🇬🇧 English</option>
                                <option value="sw" <?= $user['preferred_language']==='sw'?'selected':'' ?>>🇰🇪 Kiswahili</option>
                                <option value="fr" <?= $user['preferred_language']==='fr'?'selected':'' ?>>🇫🇷 Français</option>
                                <option value="de" <?= $user['preferred_language']==='de'?'selected':'' ?>>🇩🇪 Deutsch</option>
                                <option value="zh" <?= $user['preferred_language']==='zh'?'selected':'' ?>>🇨🇳 中文</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?= t('email') ?></label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:var(--bg);cursor:not-allowed;">
                        <small style="color:var(--text-light);">Email cannot be changed.</small>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary"><i class="fas fa-save"></i> <?= t('save_changes') ?></button>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="table-card">
            <div class="table-header"><h3>Change Password</h3></div>
            <div style="padding:24px;">
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary"><i class="fas fa-lock"></i> Change Password</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
