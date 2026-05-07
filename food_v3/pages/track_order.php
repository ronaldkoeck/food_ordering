<?php
$pageTitle = 'Track Order';
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/login.php');

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

$orderNumber = sanitize($_GET['order'] ?? '');
$order = null;
$orderItems = [];

if ($orderNumber) {
    $order = $conn->query("SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.order_number = '$orderNumber' AND o.user_id = $userId")->fetch_assoc();
    if ($order) {
        $orderItems = $conn->query("SELECT oi.*, m.name, m.name_sw, m.name_fr, m.name_de, m.name_zh, m.image FROM order_items oi JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.order_id = {$order['id']}")->fetch_all(MYSQLI_ASSOC);
    }
}

// Get all active orders for user
$activeOrders = $conn->query("SELECT * FROM orders WHERE user_id = $userId AND status NOT IN ('delivered','cancelled') ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$statusSteps = ['pending', 'confirmed', 'preparing', 'ready', 'delivered'];
$currentStep = $order ? array_search($order['status'], $statusSteps) : -1;
if ($order && $order['status'] === 'cancelled') $currentStep = -2;

$statusColors = [
    'pending' => 'status-pending', 'confirmed' => 'status-confirmed',
    'preparing' => 'status-preparing', 'ready' => 'status-ready',
    'delivered' => 'status-delivered', 'cancelled' => 'status-cancelled'
];

include '../includes/header.php';
?>


<div class="page-hero">
    <div class="container">
        <h1><?= t('track_order') ?></h1>
        <p>Track your food order in real time</p>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php"><?= t('home') ?></a>
            <span class="sep">/</span>
            <span><?= t('track_order') ?></span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <!-- Search for order -->
        <div class="search-filter-bar" style="max-width:500px; margin:0 auto 30px;">
            <form method="GET" style="display:flex; gap:12px; width:100%; flex-wrap:wrap;">
                <div class="search-input-wrap" style="flex:1; min-width:200px;">
                    <i class="fas fa-search"></i>
                    <input type="text" name="order" placeholder="Enter Order Number (e.g., HFO-XXX)" value="<?= htmlspecialchars($orderNumber) ?>">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Track</button>
            </form>
        </div>
        
        <?php if ($orderNumber && !$order): ?>
        <div class="alert alert-error" style="max-width:500px; margin:0 auto 30px;">
            <i class="fas fa-exclamation-circle"></i> Order not found. Please check your order number.
        </div>
        <?php endif; ?>
        
        <!-- Active Orders Quick Access -->
        <?php if (!empty($activeOrders) && !$orderNumber): ?>
        <div class="table-card" style="margin-bottom:30px;">
            <div class="table-header">
                <h3>Your Active Orders</h3>
            </div>
            <?php foreach ($activeOrders as $ao): ?>
            <div style="display:flex; justify-content:space-between; align-items:center; padding:16px 24px; border-bottom:1px solid var(--border);">
                <div>
                    <strong><?= $ao['order_number'] ?></strong>
                    <span style="font-size:13px; color:var(--text-light); margin-left:12px;"><?= date('M d, Y H:i', strtotime($ao['created_at'])) ?></span>
                </div>
                <div style="display:flex; align-items:center; gap:12px;">
                    <span class="status-badge <?= $statusColors[$ao['status']] ?>">
                        <?= t($ao['status']) ?>
                    </span>
                    <a href="?order=<?= $ao['order_number'] ?>" class="btn btn-sm btn-primary">Track</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($order): ?>
        <!-- Order Details -->
        <div style="max-width:800px; margin:0 auto;">
            <!-- Order Header -->
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-number"><?= t('order_number') ?><?= $order['order_number'] ?></div>
                        <div class="order-date"><?= date('F d, Y \a\t H:i', strtotime($order['created_at'])) ?></div>
                    </div>
                    <span class="status-badge <?= $statusColors[$order['status']] ?>">
                        <?= t($order['status']) ?>
                    </span>
                </div>
                
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:16px; margin-bottom:20px;">
                    <div style="text-align:center; padding:12px; background:var(--bg); border-radius:10px;">
                        <div style="font-size:11px; color:var(--text-light); text-transform:uppercase; letter-spacing:1px;">Delivery Type</div>
                        <div style="font-weight:600; margin-top:4px;">
                            <?= $order['delivery_type'] === 'room_service' ? '🛏️ Room Service' : ($order['delivery_type'] === 'table' ? '🪑 Table Service' : '🥡 Takeaway') ?>
                        </div>
                    </div>
                    <?php if ($order['delivery_location']): ?>
                    <div style="text-align:center; padding:12px; background:var(--bg); border-radius:10px;">
                        <div style="font-size:11px; color:var(--text-light); text-transform:uppercase; letter-spacing:1px;">Location</div>
                        <div style="font-weight:600; margin-top:4px;">📍 <?= htmlspecialchars($order['delivery_location']) ?></div>
                    </div>
                    <?php endif; ?>
                    <div style="text-align:center; padding:12px; background:var(--bg); border-radius:10px;">
                        <div style="font-size:11px; color:var(--text-light); text-transform:uppercase; letter-spacing:1px;">Payment</div>
                        <div style="font-weight:600; margin-top:4px;">
                            <?= $order['payment_method'] === 'mpesa' ? '📱 M-Pesa' : ($order['payment_method'] === 'card' ? '💳 Card' : ($order['payment_method'] === 'room_charge' ? '🏨 Room Charge' : '💵 Cash')) ?>
                        </div>
                    </div>
                    <div style="text-align:center; padding:12px; background:var(--bg); border-radius:10px;">
                        <div style="font-size:11px; color:var(--text-light); text-transform:uppercase; letter-spacing:1px;">Total</div>
                        <div style="font-weight:700; color:var(--primary); font-size:18px; margin-top:4px;"><?= CURRENCY ?> <?= number_format($order['total_amount'], 2) ?></div>
                    </div>
                </div>
                
                <?php if ($order['status'] !== 'cancelled'): ?>
                <!-- Order Tracker -->
                <div id="orderTracker" data-order-id="<?= $order['id'] ?>">
                    <h4 style="font-weight:700; margin-bottom:16px;">Order Progress</h4>
                    <div class="order-tracker" style="padding:0 20px;">
                        <div class="tracker-progress" id="trackerProgress" style="width: <?= $currentStep >= 0 ? ($currentStep / (count($statusSteps) - 1)) * 100 : 0 ?>%;"></div>
                        <?php
                        $stepIcons = ['fa-receipt', 'fa-check-circle', 'fa-fire', 'fa-bell', 'fa-motorcycle'];
                        $stepLabels = ['Order Placed', 'Confirmed', 'Preparing', 'Ready', 'Delivered'];
                        foreach ($statusSteps as $i => $step):
                            $isDone = $currentStep > $i;
                            $isActive = $currentStep === $i;
                        ?>
                        <div class="tracker-step <?= $isDone ? 'done' : ($isActive ? 'active' : '') ?>">
                            <div class="tracker-icon">
                                <i class="fas <?= $isDone ? 'fa-check' : $stepIcons[$i] ?>"></i>
                            </div>
                            <div class="tracker-label"><?= $stepLabels[$i] ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-error">
                    <i class="fas fa-times-circle"></i> This order has been cancelled.
                    <?php if ($order['admin_notes']): ?> Note: <?= htmlspecialchars($order['admin_notes']) ?><?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- Estimated time -->
                <?php if (in_array($order['status'], ['confirmed','preparing','ready'])): ?>
                <div style="background:var(--primary-light); border-radius:10px; padding:14px 20px; margin-top:16px; display:flex; align-items:center; gap:10px;">
                    <i class="fas fa-clock" style="color:var(--primary); font-size:20px;"></i>
                    <div>
                        <div style="font-weight:700;">Estimated delivery in <?= $order['estimated_time'] ?? 30 ?> minutes</div>
                        <div style="font-size:13px; color:var(--text-light);">Our team is working hard to get your food ready!</div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Order Items -->
            <div class="table-card" style="margin-top:20px;">
                <div class="table-header">
                    <h3>Order Items</h3>
                    <span style="color:var(--text-light); font-size:14px;"><?= count($orderItems) ?> items</span>
                </div>
                <?php foreach ($orderItems as $item): ?>
                <div style="display:flex; justify-content:space-between; align-items:center; padding:16px 24px; border-bottom:1px solid var(--border);">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div style="width:48px; height:48px; background:var(--bg); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">🍽️</div>
                        <div>
                            <div style="font-weight:600;"><?= getMenuItemName($item) ?></div>
                            <div style="font-size:13px; color:var(--text-light);">x <?= $item['quantity'] ?> @ <?= CURRENCY ?> <?= number_format($item['unit_price'], 2) ?></div>
                        </div>
                    </div>
                    <div style="font-weight:700; color:var(--primary);"><?= CURRENCY ?> <?= number_format($item['subtotal'], 2) ?></div>
                </div>
                <?php endforeach; ?>
                <div style="padding:16px 24px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px;">
                        <span>Subtotal</span>
                        <span><?= CURRENCY ?> <?= number_format($order['total_amount'] / 1.16, 2) ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:14px;">
                        <span>VAT (16%)</span>
                        <span><?= CURRENCY ?> <?= number_format($order['total_amount'] - ($order['total_amount'] / 1.16), 2) ?></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:18px; font-weight:700; border-top:2px solid var(--border); padding-top:12px; color:var(--primary);">
                        <span>Total</span>
                        <span><?= CURRENCY ?> <?= number_format($order['total_amount'], 2) ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div style="display:flex; gap:12px; margin-top:20px; flex-wrap:wrap;">
                <a href="my_orders.php" class="btn" style="background:var(--bg); border:2px solid var(--border);">
                    <i class="fas fa-arrow-left"></i> All Orders
                </a>
                <a href="menu.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Order Again
                </a>
                <?php if (in_array($order['status'], ['pending'])): ?>
                <form method="POST" action="cancel_order.php" onsubmit="return confirm('Are you sure you want to cancel this order?')">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <button type="submit" class="btn" style="background:#fee2e2; color:var(--accent); border:none;">
                        <i class="fas fa-times"></i> Cancel Order
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        
        <?php elseif (empty($activeOrders)): ?>
        <!-- No orders CTA -->
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>No Active Orders</h3>
            <p>You don't have any active orders. Place an order from our delicious menu!</p>
            <a href="menu.php" class="btn btn-primary btn-lg" style="margin-top:20px;">
                <i class="fas fa-utensils"></i> Browse Menu
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
