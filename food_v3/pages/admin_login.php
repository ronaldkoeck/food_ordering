<?php
require_once '../includes/config.php';

// If already authenticated as admin, go straight to admin panel
if (isLoggedIn() && isAdmin() && isset($_SESSION['admin_access_granted'])) {
    redirect(SITE_URL . '/admin/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username   = trim($_POST['username'] ?? '');
    $password   = trim($_POST['password'] ?? '');
    $accessCode = trim($_POST['access_code'] ?? '');

    // Define valid credentials
    $validUsername   = 'admin';
    $validPassword   = 'admin123';
    $validAccessCode = '123456';

    if ($username !== $validUsername) {
        $error = 'Invalid username.';
    } elseif ($password !== $validPassword) {
        $error = 'Invalid password.';
    } elseif ($accessCode !== $validAccessCode) {
        $error = 'Invalid access code.';
    } else {
        // All correct — set admin session directly (no DB lookup needed)
        $conn = getDBConnection();
        $admin = $conn->query("SELECT * FROM users WHERE role='admin' LIMIT 1")->fetch_assoc();
        $conn->close();

        // Use DB record if available, otherwise use hardcoded fallback
        $_SESSION['user_id']              = $admin['id'] ?? 1;
        $_SESSION['user_name']            = $admin['full_name'] ?? 'Hotel Admin';
        $_SESSION['role']                 = 'admin';
        $_SESSION['admin_access_granted'] = true;
        redirect(SITE_URL . '/admin/index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login &mdash; <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'DM Sans',sans-serif;background:linear-gradient(135deg,#0f172a 0%,#1e3a2f 50%,#0f172a 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .login-wrap{width:100%;max-width:420px}

        /* Back link */
        .back-link{display:inline-flex;align-items:center;gap:8px;color:rgba(255,255,255,.5);font-size:13px;margin-bottom:24px;transition:.2s}
        .back-link:hover{color:rgba(255,255,255,.9)}

        /* Card */
        .card{background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.4)}

        /* Header */
        .card-header{background:linear-gradient(135deg,#0f172a,#1a3a2a);padding:36px 36px 28px;text-align:center}
        .shield-icon{width:64px;height:64px;background:linear-gradient(135deg,#16a34a,#15803d);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:28px;color:#fff;box-shadow:0 8px 24px rgba(22,163,74,.4)}
        .card-header h1{font-family:'Playfair Display',serif;color:#fff;font-size:24px;margin-bottom:6px}
        .card-header p{color:rgba(255,255,255,.5);font-size:13px}

        /* Body */
        .card-body{padding:32px 36px 36px}

        /* Alert */
        .alert{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;border-radius:10px;padding:12px 16px;font-size:13.5px;margin-bottom:20px;display:flex;align-items:center;gap:10px}

        /* Form */
        .form-group{margin-bottom:18px}
        .form-label{display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#64748b;margin-bottom:7px}
        .input-wrap{position:relative}
        .input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px}
        input{width:100%;padding:12px 14px 12px 40px;border:1.5px solid #e2e8f0;border-radius:10px;font-family:inherit;font-size:14px;color:#1e293b;outline:none;transition:.2s;background:#f8fafc}
        input:focus{border-color:#16a34a;background:#fff;box-shadow:0 0 0 3px rgba(22,163,74,.12)}
        .toggle-pw{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;padding:4px}

        /* Access code hint */
        .access-hint{display:flex;align-items:center;gap:6px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:8px 12px;margin-top:8px;font-size:12px;color:#15803d}

        /* Submit */
        .btn-submit{width:100%;padding:14px;background:linear-gradient(135deg,#16a34a,#15803d);color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:15px;font-weight:700;cursor:pointer;transition:.2s;display:flex;align-items:center;justify-content:center;gap:10px;margin-top:8px}
        .btn-submit:hover{background:linear-gradient(135deg,#15803d,#14532d);transform:translateY(-1px);box-shadow:0 6px 20px rgba(22,163,74,.35)}
        .btn-submit:active{transform:translateY(0)}

        /* Divider */
        .divider{height:1px;background:#e2e8f0;margin:20px 0}

        /* Footer note */
        .footer-note{text-align:center;font-size:12px;color:#94a3b8}
        .footer-note a{color:#16a34a;font-weight:600}

        /* Credentials box */
        .credentials-box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:14px 16px;margin-bottom:20px;font-size:12.5px;color:#64748b}
        .credentials-box strong{color:#1e293b;display:block;margin-bottom:6px;font-size:13px}
        .cred-row{display:flex;justify-content:space-between;padding:3px 0}
        .cred-row span:last-child{font-weight:700;color:#16a34a;font-family:monospace;font-size:13px}
    </style>
</head>
<body>
<div class="login-wrap">
    <a href="<?= SITE_URL ?>/index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Website</a>

    <div class="card">
        <div class="card-header">
            <div class="shield-icon"><i class="fas fa-shield-alt"></i></div>
            <h1>Admin Access</h1>
            <p>Restricted area &mdash; authorized personnel only</p>
        </div>

        <div class="card-body">
            <?php if ($error): ?>
            <div class="alert"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- Credentials hint box -->
            <div class="credentials-box">
                <strong><i class="fas fa-key" style="color:#16a34a;margin-right:6px"></i> Login Credentials</strong>
                <div class="cred-row"><span>Username</span><span>admin</span></div>
                <div class="cred-row"><span>Password</span><span>admin123</span></div>
                <div class="cred-row"><span>Access Code</span><span>123456</span></div>
            </div>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" placeholder="Enter admin username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus autocomplete="username">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="passwordField" placeholder="Enter admin password" required autocomplete="current-password">
                        <button type="button" class="toggle-pw" onclick="togglePw()"><i class="fas fa-eye" id="pwIcon"></i></button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Access Code</label>
                    <div class="input-wrap">
                        <i class="fas fa-key"></i>
                        <input type="password" name="access_code" id="accessField" placeholder="Enter 6-digit access code" maxlength="6" required autocomplete="off">
                        <button type="button" class="toggle-pw" onclick="toggleAccess()"><i class="fas fa-eye" id="accessIcon"></i></button>
                    </div>
                    <div class="access-hint"><i class="fas fa-info-circle"></i> Enter the 6-digit security access code</div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-sign-in-alt"></i> Access Admin Panel
                </button>
            </form>

            <div class="divider"></div>
            <div class="footer-note"><a href="<?= SITE_URL ?>/index.php"><i class="fas fa-home"></i> Return to Homepage</a></div>
        </div>
    </div>
</div>

<script>
function togglePw() {
    const f = document.getElementById('passwordField');
    const i = document.getElementById('pwIcon');
    f.type = f.type === 'password' ? 'text' : 'password';
    i.className = f.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
function toggleAccess() {
    const f = document.getElementById('accessField');
    const i = document.getElementById('accessIcon');
    f.type = f.type === 'password' ? 'text' : 'password';
    i.className = f.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
// Only allow numbers in access code field
document.getElementById('accessField').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>
</body>
</html>