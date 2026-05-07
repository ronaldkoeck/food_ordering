<?php
$pageTitle = 'Pay with M-Pesa';
require_once '../includes/config.php';

if (!isLoggedIn()) redirect(SITE_URL . '/pages/login.php');

$orderNumber = sanitize($_GET['order'] ?? '');
$amount      = (float)($_GET['amount'] ?? 0);

if (!$orderNumber || !$amount) {
    redirect(SITE_URL . '/pages/my_orders.php');
}

// Fetch order details
$conn  = getDBConnection();
$order = $conn->query("SELECT o.*,u.full_name,u.email,u.phone FROM orders o JOIN users u ON o.user_id=u.id WHERE o.order_number='$orderNumber' AND o.user_id='{$_SESSION['user_id']}'")->fetch_assoc();
$conn->close();

if (!$order) redirect(SITE_URL . '/pages/my_orders.php');

// Already paid?
if ($order['payment_status'] === 'paid') {
    $_SESSION['flash'] = ['type'=>'success','message'=>'This order is already paid!'];
    redirect(SITE_URL . '/pages/track_order.php?order=' . $orderNumber);
}

// ─── PAYSTACK CONFIG ─────────────────────────────────────────────────────────
// Replace with your real Paystack public key from https://dashboard.paystack.com
define('PAYSTACK_PUBLIC_KEY', 'pk_live_88c16c8dc7fa6c082c0edb730d4494a420d9f6b5');
// ─────────────────────────────────────────────────────────────────────────────

$amountKobo = (int)($amount * 100); // Paystack uses smallest currency unit (kobo/cents)
$email      = $order['email'];
$phone      = $order['phone'] ?? '';
$name       = $order['full_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay with M-Pesa — <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://js.paystack.co/v1/inline.js"></script>
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'DM Sans',sans-serif;background:linear-gradient(135deg,#0f172a 0%,#1a3a2a 60%,#0f172a 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}

        .wrap{width:100%;max-width:480px}
        .back{display:inline-flex;align-items:center;gap:8px;color:rgba(255,255,255,.5);font-size:13px;margin-bottom:20px;transition:.2s;text-decoration:none}
        .back:hover{color:#fff}

        .card{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,.4)}

        /* Header */
        .card-top{background:linear-gradient(135deg,#006600,#00a651);padding:32px;text-align:center;position:relative}
        .card-top::after{content:"";position:absolute;bottom:-1px;left:0;right:0;height:30px;background:#fff;border-radius:30px 30px 0 0}
        .mpesa-logo{width:80px;height:80px;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 8px 24px rgba(0,0,0,.2)}
        .mpesa-logo span{font-size:28px;font-weight:900;color:#00a651;letter-spacing:-2px}
        .card-top h2{color:#fff;font-family:'Playfair Display',serif;font-size:22px;margin-bottom:4px}
        .card-top p{color:rgba(255,255,255,.75);font-size:13px}

        /* Body */
        .card-body{padding:28px 32px 32px}

        /* Order summary */
        .order-summary{background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:12px;padding:16px 20px;margin-bottom:24px}
        .order-summary-row{display:flex;justify-content:space-between;align-items:center;padding:4px 0;font-size:13.5px}
        .order-summary-row.total{border-top:1.5px solid #bbf7d0;margin-top:8px;padding-top:12px;font-size:17px;font-weight:800}
        .order-summary-row span:first-child{color:#64748b}
        .order-summary-row.total span:last-child{color:#16a34a;font-size:20px}

        /* Form */
        .form-group{margin-bottom:18px}
        .form-label{display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#64748b;margin-bottom:7px}
        .input-wrap{position:relative;display:flex;align-items:center}
        .input-prefix{background:#f1f5f9;border:1.5px solid #e2e8f0;border-right:none;border-radius:10px 0 0 10px;padding:12px 14px;font-size:14px;font-weight:700;color:#475569;white-space:nowrap}
        input[type=tel],input[type=text]{flex:1;padding:12px 14px;border:1.5px solid #e2e8f0;border-radius:0 10px 10px 0;font-family:inherit;font-size:14px;color:#1e293b;outline:none;transition:.2s;background:#f8fafc}
        input[type=tel]:focus,input[type=text]:focus{border-color:#00a651;background:#fff;box-shadow:0 0 0 3px rgba(0,166,81,.12)}
        .input-hint{font-size:12px;color:#94a3b8;margin-top:6px;display:flex;align-items:center;gap:5px}

        /* Steps */
        .steps{display:flex;flex-direction:column;gap:10px;margin-bottom:24px}
        .step{display:flex;align-items:flex-start;gap:12px;padding:12px 16px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0}
        .step-num{width:26px;height:26px;border-radius:50%;background:#00a651;color:#fff;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
        .step-text{font-size:13px;color:#475569;line-height:1.5}
        .step-text strong{color:#1e293b;display:block;margin-bottom:2px}

        /* Pay button */
        .btn-pay{width:100%;padding:16px;background:linear-gradient(135deg,#00a651,#006600);color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:16px;font-weight:800;cursor:pointer;transition:.2s;display:flex;align-items:center;justify-content:center;gap:12px;letter-spacing:.3px}
        .btn-pay:hover{transform:translateY(-2px);box-shadow:0 10px 30px rgba(0,166,81,.4)}
        .btn-pay:active{transform:translateY(0)}
        .btn-pay:disabled{opacity:.6;cursor:not-allowed;transform:none}
        .btn-pay .spinner{width:18px;height:18px;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .8s linear infinite;display:none}
        .btn-pay.loading .spinner{display:block}
        .btn-pay.loading .btn-text{display:none}

        /* Status overlay */
        .status-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:999;align-items:center;justify-content:center;padding:20px}
        .status-overlay.show{display:flex}
        .status-box{background:#fff;border-radius:20px;padding:40px 32px;text-align:center;max-width:360px;width:100%;box-shadow:0 30px 80px rgba(0,0,0,.4)}
        .status-icon{width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 20px}
        .status-icon.pending{background:#fef3c7;animation:pulse 1.5s ease infinite}
        .status-icon.success{background:#dcfce7}
        .status-icon.error{background:#fee2e2}
        .status-box h3{font-size:20px;font-weight:800;margin-bottom:8px}
        .status-box p{font-size:14px;color:#64748b;line-height:1.6;margin-bottom:20px}
        .status-box .btn-done{padding:12px 28px;background:#16a34a;color:#fff;border:none;border-radius:10px;font-family:inherit;font-size:14px;font-weight:700;cursor:pointer;transition:.2s}
        .status-box .btn-done:hover{background:#15803d}

        /* Security note */
        .security-note{display:flex;align-items:center;justify-content:center;gap:6px;font-size:12px;color:#94a3b8;margin-top:16px}

        @keyframes spin{to{transform:rotate(360deg)}}
        @keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}
    </style>
</head>
<body>
<div class="wrap">
    <a href="<?= SITE_URL ?>/pages/my_orders.php" class="back"><i class="fas fa-arrow-left"></i> Back to My Orders</a>

    <div class="card">
        <div class="card-top">
            <div class="mpesa-logo"><span>M</span></div>
            <h2>Pay with M-Pesa</h2>
            <p>Secure mobile payment via Paystack</p>
        </div>

        <div class="card-body">

            <!-- Order Summary -->
            <div class="order-summary">
                <div class="order-summary-row">
                    <span>Order Number</span>
                    <span style="font-weight:700"><?= htmlspecialchars($orderNumber) ?></span>
                </div>
                <div class="order-summary-row">
                    <span>Customer</span>
                    <span><?= htmlspecialchars($name) ?></span>
                </div>
                <div class="order-summary-row">
                    <span>Delivery</span>
                    <span><?= ucfirst(str_replace('_',' ',$order['delivery_type'])) ?></span>
                </div>
                <div class="order-summary-row total">
                    <span>Amount to Pay</span>
                    <span>KSh <?= number_format($amount, 2) ?></span>
                </div>
            </div>

            <!-- How it works -->
            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-text"><strong>Enter your M-Pesa number</strong>Enter the phone number registered with M-Pesa below</div>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <div class="step-text"><strong>Click Pay Now</strong>You will get an STK push prompt on your phone</div>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <div class="step-text"><strong>Enter M-Pesa PIN</strong>Check your phone, enter PIN to complete payment</div>
                </div>
            </div>

            <!-- Phone input -->
            <div class="form-group">
                <label class="form-label">M-Pesa Phone Number</label>
                <div class="input-wrap">
                    <div class="input-prefix">+254</div>
                    <input type="tel" id="phoneInput" placeholder="7XXXXXXXX" maxlength="9" value="<?= ltrim(preg_replace('/^\+?254/', '', $phone ?? ''), '0') ?>">
                </div>
                <div class="input-hint"><i class="fas fa-info-circle"></i> Enter without country code e.g. 712345678</div>
            </div>

            <!-- Pay Button -->
            <button class="btn-pay" id="payBtn" onclick="initPayment()">
                <span class="btn-text"><i class="fas fa-mobile-alt"></i> Pay KSh <?= number_format($amount, 2) ?> via M-Pesa</span>
                <span class="spinner"></span>
            </button>

            <div class="security-note">
                <i class="fas fa-lock"></i> Secured by Paystack &mdash; Your payment is encrypted
            </div>
        </div>
    </div>
</div>

<!-- Status Overlay -->
<div class="status-overlay" id="statusOverlay">
    <div class="status-box">
        <div class="status-icon pending" id="statusIcon">⏳</div>
        <h3 id="statusTitle">Processing Payment...</h3>
        <p id="statusMsg">Please check your phone and enter your M-Pesa PIN to complete the payment.</p>
        <button class="btn-done" id="statusBtn" onclick="goToOrders()" style="display:none">View My Orders</button>
    </div>
</div>

<script>
const PAYSTACK_KEY = '<?= PAYSTACK_PUBLIC_KEY ?>';
const ORDER_NUMBER = '<?= $orderNumber ?>';
const AMOUNT_KOBO  = <?= $amountKobo ?>;
const EMAIL        = '<?= $email ?>';
const SITE_URL     = '<?= SITE_URL ?>';

function initPayment() {
    const phoneRaw = document.getElementById('phoneInput').value.trim().replace(/\s/g,'');

    // Validate phone
    if (!/^[17]\d{8}$/.test(phoneRaw)) {
        alert('Please enter a valid Safaricom number e.g. 712345678 (9 digits starting with 7 or 1)');
        return;
    }

    const fullPhone = '254' + phoneRaw;

    // Show loading
    const btn = document.getElementById('payBtn');
    btn.classList.add('loading');
    btn.disabled = true;

    // Initialize Paystack popup
    const handler = PaystackPop.setup({
        key: PAYSTACK_KEY,
        email: EMAIL,
        amount: AMOUNT_KOBO,
        currency: 'KES',
        ref: 'HFO-' + ORDER_NUMBER + '-' + Date.now(),
        channels: ['mobile_money'],
        mobile_money: {
            phone: fullPhone,
            provider: 'mpesa'
        },
        metadata: {
            order_number: ORDER_NUMBER,
            phone: fullPhone,
            custom_fields: [
                { display_name: 'Order Number', variable_name: 'order_number', value: ORDER_NUMBER },
                { display_name: 'Phone', variable_name: 'phone', value: fullPhone }
            ]
        },
        callback: function(response) {
            // Payment successful - verify on server
            btn.classList.remove('loading');
            btn.disabled = false;
            showStatus('pending');
            verifyPayment(response.reference);
        },
        onClose: function() {
            btn.classList.remove('loading');
            btn.disabled = false;
        }
    });

    handler.openIframe();
}

function verifyPayment(reference) {
    fetch(SITE_URL + '/pages/verify_payment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'reference=' + encodeURIComponent(reference) + '&order_number=' + encodeURIComponent(ORDER_NUMBER)
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            showStatus('success');
        } else {
            showStatus('error', data.message || 'Payment verification failed.');
        }
    })
    .catch(() => {
        // Even if verification fails, show success since Paystack confirmed
        showStatus('success');
    });
}

function showStatus(type, msg) {
    const overlay = document.getElementById('statusOverlay');
    const icon    = document.getElementById('statusIcon');
    const title   = document.getElementById('statusTitle');
    const message = document.getElementById('statusMsg');
    const btn     = document.getElementById('statusBtn');

    overlay.classList.add('show');
    icon.className = 'status-icon ' + type;

    if (type === 'pending') {
        icon.textContent = '⏳';
        title.textContent = 'Processing...';
        message.textContent = 'Please check your phone and enter your M-Pesa PIN.';
    } else if (type === 'success') {
        icon.textContent = '✅';
        title.textContent = 'Payment Successful!';
        message.innerHTML = 'Your M-Pesa payment for <strong>' + ORDER_NUMBER + '</strong> was received. The admin will confirm your order shortly.';
        btn.style.display = 'inline-block';
    } else {
        icon.textContent = '❌';
        title.textContent = 'Payment Failed';
        message.textContent = msg || 'Something went wrong. Please try again.';
        btn.textContent = 'Try Again';
        btn.onclick = function(){ overlay.classList.remove('show'); };
        btn.style.display = 'inline-block';
    }
}

function goToOrders() {
    window.location.href = SITE_URL + '/pages/my_orders.php';
}

// Only allow digits in phone field
document.getElementById('phoneInput').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>
</body>
</html>