<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
    exit;
}

$reference   = sanitize($_POST['reference'] ?? '');
$orderNumber = sanitize($_POST['order_number'] ?? '');

if (!$reference || !$orderNumber) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
    exit;
}

// ─── PAYSTACK SECRET KEY ─────────────────────────────────────────────────────
// Replace with your real Paystack SECRET key from https://dashboard.paystack.com
$secretKey = 'sk_live_d53991b208bfbd9bf5a1cd748a260bae3eb9c811';
// ─────────────────────────────────────────────────────────────────────────────

// Verify transaction with Paystack API
$url = 'https://api.paystack.co/transaction/verify/' . rawurlencode($reference);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $secretKey,
    'Cache-Control: no-cache',
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if (!$response || $httpCode !== 200) {
    // If API call fails, still mark as pending for admin to verify manually
    $conn = getDBConnection();
    $ref  = $conn->escape_string($reference);
    $on   = $conn->escape_string($orderNumber);
    $conn->query("UPDATE orders SET payment_status='pending' WHERE order_number='$on' AND user_id='{$_SESSION['user_id']}'");
    $conn->query("UPDATE payments SET status='pending', transaction_ref='$ref' WHERE order_id=(SELECT id FROM orders WHERE order_number='$on')");
    $conn->close();
    echo json_encode(['status' => 'success', 'message' => 'Payment received, pending verification']);
    exit;
}

$data = json_decode($response, true);

if ($data && $data['status'] && $data['data']['status'] === 'success') {
    $conn = getDBConnection();
    $ref  = $conn->escape_string($reference);
    $on   = $conn->escape_string($orderNumber);
    $amt  = $data['data']['amount'] / 100; // Convert back from kobo

    // Update order payment status
    $conn->query("UPDATE orders SET payment_status='paid', status='confirmed' WHERE order_number='$on' AND user_id='{$_SESSION['user_id']}'");

    // Update payment record
    $conn->query("UPDATE payments SET status='paid', transaction_ref='$ref' WHERE order_id=(SELECT id FROM orders WHERE order_number='$on')");

    // Notify customer
    $userId = $_SESSION['user_id'];
    $msg    = $conn->escape_string("Payment of KSh " . number_format($amt, 2) . " confirmed for order $on. Your order is being prepared!");
    $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ('$userId', 'Payment Confirmed ✅', '$msg', 'payment')");

    // Notify admin
    $admin = $conn->query("SELECT id FROM users WHERE role='admin' LIMIT 1")->fetch_assoc();
    if ($admin) {
        $adminMsg = $conn->escape_string("Payment received for order $on - KSh " . number_format($amt, 2));
        $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ('{$admin['id']}', 'Payment Received 💰', '$adminMsg', 'payment')");
    }

    $conn->close();
    echo json_encode(['status' => 'success', 'message' => 'Payment verified successfully']);
} else {
    $paystackMsg = $data['data']['gateway_response'] ?? 'Payment not completed';
    echo json_encode(['status' => 'error', 'message' => $paystackMsg]);
}
?>