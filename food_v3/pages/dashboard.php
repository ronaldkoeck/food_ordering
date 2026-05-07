<?php
$pageTitle = 'Dashboard';
require_once '../includes/config.php';
if (!isLoggedIn()) redirect(SITE_URL . '/pages/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Stats
$totalOrders = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE user_id = $userId")->fetch_assoc()['cnt'];
$pendingOrders = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE user_id = $userId AND status IN ('pending','confirmed','preparing','ready')")->fetch_assoc()['cnt'];
$totalSpent = $conn->query("SELECT COALESCE(SUM(total_amount),0) as tot FROM orders WHERE user_id = $userId AND payment_status='paid'")->fetch_assoc()['tot'];
$unreadNotif = getUnreadNotifications($userId);

// Recent orders
$recentOrders = $conn->query("SELECT * FROM orders WHERE user_id = $userId ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Notifications
$notifications = $conn->query("SELECT * FROM notifications WHERE user_id = $userId ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// User details
$user = $conn->query("SELECT * FROM users WHERE id = $userId")->fetch_assoc();

$conn->close();

$statusColors = [
    'pending' => 'status-pending', 'confirmed' => 'status-confirmed',
    'preparing' => 'status-preparing', 'ready' => 'status-ready',
    'delivered' => 'status-delivered', 'cancelled' => 'status-cancelled'
];

include '../includes/header.php';
?>


<div class="page-hero">
    <div class="container">
        <h1><?= t('welcome') ?>, <?= htmlspecialchars($user['full_name']) ?>! 👋</h1>
        <p>Manage your orders and account from your personal dashboard</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="dashboard-layout">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <div class="sidebar-avatar">
                        <i class="fas fa-user" style="font-size:28px;"></i>
                    </div>
                    <div class="sidebar-name"><?= htmlspecialchars($user['full_name']) ?></div>
                    <div class="sidebar-role"><?= ucfirst($user['role']) ?></div>
                    <?php if ($user['room_number']): ?>
                    <div style="font-size:12px; margin-top:4px; opacity:0.7;">🛏️ Room <?= $user['room_number'] ?></div>
                    <?php endif; ?>
                </div>
                <nav class="sidebar-nav">
                    <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> <?= t('dashboard') ?></a>
                    <a href="menu.php"><i class="fas fa-utensils"></i> <?= t('menu') ?></a>
                    <a href="cart.php"><i class="fas fa-shopping-cart"></i> <?= t('cart') ?> <?= getCartCount() > 0 ? '<span class="cart-badge">'.getCartCount().'</span>' : '' ?></a>
                    <a href="my_orders.php"><i class="fas fa-list-alt"></i> <?= t('my_orders') ?></a>
                    <a href="track_order.php"><i class="fas fa-map-marker-alt"></i> <?= t('track_order') ?></a>
                    <a href="notifications.php"><i class="fas fa-bell"></i> <?= t('notifications') ?> <?= $unreadNotif > 0 ? "<span class='notif-badge'>$unreadNotif</span>" : '' ?></a>
                    <a href="profile.php"><i class="fas fa-user-cog"></i> <?= t('profile') ?></a>
                    <?php if (isAdmin()): ?>
                    <a href="<?= SITE_URL ?>/admin/index.php"><i class="fas fa-shield-alt"></i> <?= t('admin_panel') ?></a>
                    <?php endif; ?>
                    <a href="logout.php" style="color:var(--accent)!important;"><i class="fas fa-sign-out-alt"></i> <?= t('logout') ?></a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div>
                <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
                    <i class="fas fa-info-circle"></i> <?= $_SESSION['flash']['message'] ?>
                </div>
                <?php unset($_SESSION['flash']); endif; ?>
                
                <!-- Stats -->
                <div class="stat-cards">
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);">
                            <i class="fas fa-receipt" style="color:var(--primary);"></i>
                        </div>
                        <div>
                            <div class="stat-card-value"><?= $totalOrders ?></div>
                            <div class="stat-card-label">Total Orders</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background:linear-gradient(135deg,#fef3c7,#fde68a);">
                            <i class="fas fa-clock" style="color:#d97706;"></i>
                        </div>
                        <div>
                            <div class="stat-card-value"><?= $pendingOrders ?></div>
                            <div class="stat-card-label">Active Orders</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);">
                            <i class="fas fa-wallet" style="color:#2563eb;"></i>
                        </div>
                        <div>
                            <div class="stat-card-value"><?= CURRENCY ?> <?= number_format($totalSpent, 0) ?></div>
                            <div class="stat-card-label">Total Spent</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-icon" style="background:linear-gradient(135deg,#ede9fe,#ddd6fe);">
                            <i class="fas fa-bell" style="color:#7c3aed;"></i>
                        </div>
                        <div>
                            <div class="stat-card-value"><?= $unreadNotif ?></div>
                            <div class="stat-card-label">Notifications</div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="table-card" style="padding:24px; margin-bottom:24px;">
                    <h3 style="font-family:var(--font-display); margin-bottom:16px;">Quick Actions</h3>
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
                        <a href="menu.php" class="btn btn-primary"><i class="fas fa-utensils"></i> Order Food</a>
                        <a href="track_order.php" class="btn" style="background:var(--bg); border:2px solid var(--border);"><i class="fas fa-map-marker-alt"></i> Track Order</a>
                        <a href="my_orders.php" class="btn" style="background:var(--bg); border:2px solid var(--border);"><i class="fas fa-history"></i> Order History</a>
                        <a href="profile.php" class="btn" style="background:var(--bg); border:2px solid var(--border);"><i class="fas fa-user-cog"></i> Edit Profile</a>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="table-card" style="margin-bottom:24px;">
                    <div class="table-header">
                        <h3><i class="fas fa-list-alt" style="color:var(--primary);"></i> Recent Orders</h3>
                        <a href="my_orders.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    
                    <?php if (empty($recentOrders)): ?>
                    <div class="empty-state" style="padding:40px;">
                        <div class="empty-icon" style="font-size:3rem;">🍽️</div>
                        <h3><?= t('no_orders') ?></h3>
                        <a href="menu.php" class="btn btn-primary" style="margin-top:12px;"><?= t('order_now') ?></a>
                    </div>
                    <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td><strong><?= $order['order_number'] ?></strong></td>
                                    <td><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></td>
                                    <td><strong style="color:var(--primary);"><?= CURRENCY ?> <?= number_format($order['total_amount'], 2) ?></strong></td>
                                    <td>
                                        <span class="status-badge <?= $statusColors[$order['status']] ?? '' ?>">
                                            <?= t($order['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="track_order.php?order=<?= $order['order_number'] ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Track
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Notifications -->
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fas fa-bell" style="color:var(--primary);"></i> Recent Notifications</h3>
                        <a href="notifications.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <?php if (empty($notifications)): ?>
                    <div style="padding:30px; text-align:center; color:var(--text-light);">No notifications yet.</div>
                    <?php else: ?>
                    <?php foreach ($notifications as $notif): ?>
                    <div class="notification-item <?= !$notif['is_read'] ? 'unread' : '' ?>" data-id="<?= $notif['id'] ?>">
                        <div class="notif-icon <?= $notif['type'] ?>">
                            <i class="fas <?= $notif['type']=='order'?'fa-receipt':($notif['type']=='promo'?'fa-tag':'fa-info') ?>"></i>
                        </div>
                        <div>
                            <div class="notif-title"><?= htmlspecialchars($notif['title']) ?></div>
                            <div class="notif-message"><?= htmlspecialchars($notif['message']) ?></div>
                            <div class="notif-time"><?= date('M d, Y H:i', strtotime($notif['created_at'])) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
