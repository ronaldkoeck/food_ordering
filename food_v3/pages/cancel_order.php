<?php
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/login.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $userId = $_SESSION['user_id'];
    $conn = getDBConnection();
    $order = $conn->query("SELECT * FROM orders WHERE id=$orderId AND user_id=$userId AND status='pending'")->fetch_assoc();
    if ($order) {
        $conn->query("UPDATE orders SET status='cancelled' WHERE id=$orderId");
        $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ('$userId', 'Order Cancelled', 'Your order {$order['order_number']} has been cancelled as requested.', 'order')");
        $_SESSION['flash'] = ['type'=>'info','message'=>'Order cancelled successfully.'];
    } else {
        $_SESSION['flash'] = ['type'=>'error','message'=>'Cannot cancel this order.'];
    }
    $conn->close();
}
redirect(SITE_URL . '/pages/my_orders.php');
