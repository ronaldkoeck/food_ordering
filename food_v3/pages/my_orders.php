<?php
$pageTitle = 'My Orders';
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/login.php');

$conn = getDBConnection();
$userId = $_SESSION['user_id'];
$statusFilter = sanitize($_GET['status'] ?? '');
$where = "WHERE o.user_id = $userId";
if ($statusFilter) $where .= " AND o.status='$statusFilter'";
$orders = $conn->query("SELECT o.*, (SELECT COUNT(*) FROM order_items WHERE order_id=o.id) as item_count FROM orders o $where ORDER BY o.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$statusColors = ['pending'=>'status-pending','confirmed'=>'status-confirmed','preparing'=>'status-preparing','ready'=>'status-ready','delivered'=>'status-delivered','cancelled'=>'status-cancelled'];
include '../includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1><?= t('my_orders') ?></h1>
        <div class="breadcrumb"><a href="<?= SITE_URL ?>/index.php"><?= t('home') ?></a><span class="sep">/</span><span><?= t('my_orders') ?></span></div>
    </div>
</div>
<section class="section">
    <div class="container">
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:24px;">
            <a href="my_orders.php" class="btn btn-sm <?= !$statusFilter?'btn-primary':'' ?>" style="<?= !$statusFilter?'':'background:white;border:2px solid var(--border);' ?>">All</a>
            <?php foreach(['pending','confirmed','preparing','ready','delivered','cancelled'] as $s): ?>
            <a href="?status=<?= $s ?>" class="btn btn-sm <?= $statusFilter===$s?'btn-primary':'' ?>" style="<?= $statusFilter===$s?'':'background:white;border:2px solid var(--border);' ?>"><?= ucfirst($s) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if(empty($orders)): ?>
        <div class="empty-state">
            <div class="empty-icon">🍽️</div>
            <h3><?= t('no_orders') ?></h3>
            <a href="menu.php" class="btn btn-primary btn-lg" style="margin-top:16px;"><i class="fas fa-utensils"></i> Browse Menu</a>
        </div>
        <?php else: ?>
        <?php foreach($orders as $order): ?>
        <div class="order-card">
            <div class="order-header">
                <div>
                    <div class="order-number"><?= t('order_number') ?><?= $order['order_number'] ?></div>
                    <div class="order-date"><?= date('F d, Y \a\t H:i', strtotime($order['created_at'])) ?> &bull; <?= $order['item_count'] ?> items</div>
                </div>
                <span class="status-badge <?= $statusColors[$order['status']] ?? '' ?>"><?= t($order['status']) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                <div style="display:flex;gap:16px;font-size:14px;color:var(--text-light);">
                    <span>💳 <?= strtoupper($order['payment_method']) ?></span>
                    <span>📦 <?= ucfirst(str_replace('_',' ',$order['delivery_type'])) ?></span>
                    <?php if($order['delivery_location']): ?><span>📍 <?= htmlspecialchars($order['delivery_location']) ?></span><?php endif; ?>
                </div>
                <div style="display:flex;align-items:center;gap:16px;">
                    <strong style="font-size:18px;color:var(--primary);"><?= CURRENCY ?> <?= number_format($order['total_amount'],2) ?></strong>
                    <a href="track_order.php?order=<?= $order['order_number'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-map-marker-alt"></i> Track</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
