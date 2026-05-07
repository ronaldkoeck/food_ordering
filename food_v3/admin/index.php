<?php
require_once '../includes/config.php';
require_once 'layout.php';
if (!isLoggedIn() || !isAdmin() || !isset($_SESSION['admin_access_granted'])) redirect(SITE_URL . '/pages/admin_login.php');

$conn = getDBConnection();
$totalOrders   = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$pendingOrders = $conn->query("SELECT COUNT(*) c FROM orders WHERE status='pending'")->fetch_assoc()['c'];
$todayOrders   = $conn->query("SELECT COUNT(*) c FROM orders WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
$totalRevenue  = $conn->query("SELECT COALESCE(SUM(total_amount),0) t FROM orders WHERE status='delivered'")->fetch_assoc()['t'];
$todayRevenue  = $conn->query("SELECT COALESCE(SUM(total_amount),0) t FROM orders WHERE status='delivered' AND DATE(created_at)=CURDATE()")->fetch_assoc()['t'];
$totalCustomers= $conn->query("SELECT COUNT(*) c FROM users WHERE role='customer'")->fetch_assoc()['c'];
$menuCount     = $conn->query("SELECT COUNT(*) c FROM menu_items WHERE is_available=1")->fetch_assoc()['c'];

$recentOrders  = $conn->query("SELECT o.*,u.full_name,u.email FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
$topItems      = $conn->query("SELECT m.name,m.image,SUM(oi.quantity) qty FROM order_items oi JOIN menu_items m ON oi.menu_item_id=m.id GROUP BY m.id ORDER BY qty DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$lowStock      = $conn->query("SELECT * FROM inventory WHERE quantity<=reorder_level LIMIT 4")->fetch_all(MYSQLI_ASSOC);
$monthlyData   = $conn->query("SELECT DATE_FORMAT(created_at,'%b') mo, COUNT(*) cnt, COALESCE(SUM(total_amount),0) rev FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at,'%Y-%m') ORDER BY created_at ASC")->fetch_all(MYSQLI_ASSOC);
$statusBreakdown = $conn->query("SELECT status, COUNT(*) cnt FROM orders GROUP BY status")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$statusMap = ['pending'=>'badge-pending','confirmed'=>'badge-confirmed','preparing'=>'badge-preparing','ready'=>'badge-ready','delivered'=>'badge-delivered','cancelled'=>'badge-cancelled'];

adminHead('Dashboard');
?>
<body>
<?php adminSidebar('dashboard'); ?>
<div class="admin-body">
<?php adminTopbar('Dashboard', 'Welcome back, ' . htmlspecialchars(explode(' ',$_SESSION['user_name'])[0]) . '! Here\'s what\'s happening today.'); ?>
<div class="main-content">

<?php if(isset($_SESSION['flash'])): ?>
<div class="alert alert-<?= $_SESSION['flash']['type'] ?>"><?= $_SESSION['flash']['message'] ?></div>
<?php unset($_SESSION['flash']); endif; ?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;"><i class="fas fa-receipt" style="color:#16a34a"></i></div>
        <div>
            <div class="stat-value"><?= number_format($totalOrders) ?></div>
            <div class="stat-label">Total Orders</div>
            <div class="stat-change up"><i class="fas fa-arrow-up"></i> <?= $todayOrders ?> today</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;"><i class="fas fa-clock" style="color:#f59e0b"></i></div>
        <div>
            <div class="stat-value"><?= $pendingOrders ?></div>
            <div class="stat-label">Pending Orders</div>
            <?php if($pendingOrders > 0): ?><div class="stat-change down"><i class="fas fa-exclamation-circle"></i> Needs attention</div><?php endif; ?>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;"><i class="fas fa-coins" style="color:#3b82f6"></i></div>
        <div>
            <div class="stat-value" style="font-size:20px;"><?= CURRENCY ?> <?= number_format($totalRevenue,0) ?></div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-change up"><?= CURRENCY ?> <?= number_format($todayRevenue,0) ?> today</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#ede9fe;"><i class="fas fa-users" style="color:#7c3aed"></i></div>
        <div>
            <div class="stat-value"><?= $totalCustomers ?></div>
            <div class="stat-label">Customers</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2;"><i class="fas fa-calendar-day" style="color:#ef4444"></i></div>
        <div>
            <div class="stat-value"><?= $todayOrders ?></div>
            <div class="stat-label">Today's Orders</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;"><i class="fas fa-utensils" style="color:#16a34a"></i></div>
        <div>
            <div class="stat-value"><?= $menuCount ?></div>
            <div class="stat-label">Menu Items</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;margin-bottom:20px">

<!-- Recent Orders -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-receipt" style="color:var(--primary)"></i> Recent Orders</h3>
        <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-ghost btn-sm">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Order</th><th>Customer</th><th>Amount</th><th>Status</th><th>Time</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach($recentOrders as $o): ?>
            <tr>
                <td><span class="font-bold"><?= $o['order_number'] ?></span></td>
                <td>
                    <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($o['full_name']) ?></div>
                    <div style="color:var(--text-m);font-size:11px"><?= htmlspecialchars($o['email']) ?></div>
                </td>
                <td><span class="font-bold text-primary"><?= CURRENCY ?> <?= number_format($o['total_amount'],0) ?></span></td>
                <td><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                <td style="color:var(--text-m);font-size:12px"><?= date('H:i',strtotime($o['created_at'])) ?></td>
                <td>
                    <div class="actions">
                        <a href="<?= SITE_URL ?>/admin/orders.php?view=<?= $o['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                        <?php if($o['status']==='pending'): ?>
                        <a href="<?= SITE_URL ?>/admin/orders.php?approve=<?= $o['id'] ?>" class="btn btn-primary btn-sm" onclick="return confirm('Approve?')"><i class="fas fa-check"></i></a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Right panel -->
<div style="display:flex;flex-direction:column;gap:16px">

    <!-- Order Status Breakdown -->
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-chart-pie" style="color:var(--primary)"></i> Order Status</h3></div>
        <div class="card-body" style="padding:16px">
            <?php
            $statusTotals = [];
            foreach($statusBreakdown as $s) $statusTotals[$s['status']] = $s['cnt'];
            $total = array_sum($statusTotals) ?: 1;
            $statusInfo = [
                'pending'   => ['#f59e0b','⏳'],
                'confirmed' => ['#3b82f6','✅'],
                'preparing' => ['#7c3aed','👨‍🍳'],
                'ready'     => ['#16a34a','🔔'],
                'delivered' => ['#15803d','😋'],
                'cancelled' => ['#ef4444','❌'],
            ];
            foreach($statusInfo as $s => [$color,$icon]):
                $cnt = $statusTotals[$s] ?? 0;
                $pct = round($cnt/$total*100);
            ?>
            <div style="margin-bottom:10px">
                <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:600;margin-bottom:4px">
                    <span><?= $icon ?> <?= ucfirst($s) ?></span>
                    <span><?= $cnt ?> (<?= $pct ?>%)</span>
                </div>
                <div style="height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden">
                    <div style="height:100%;width:<?= $pct ?>%;background:<?= $color ?>;border-radius:3px;transition:.8s"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <?php if(!empty($lowStock)): ?>
    <div class="card">
        <div class="card-header">
            <h3 style="color:var(--accent)"><i class="fas fa-exclamation-triangle"></i> Low Stock</h3>
            <a href="<?= SITE_URL ?>/admin/inventory.php" class="btn btn-danger btn-sm">View</a>
        </div>
        <?php foreach($lowStock as $item): ?>
        <div style="padding:10px 16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;font-size:13px">
            <span class="font-bold"><?= htmlspecialchars($item['item_name']) ?></span>
            <span class="badge badge-low"><?= $item['quantity'] ?> <?= $item['unit'] ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-bolt" style="color:var(--primary)"></i> Quick Actions</h3></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:8px">
            <a href="<?= SITE_URL ?>/admin/orders.php?status=pending" class="btn btn-primary btn-full"><i class="fas fa-bell"></i> Review Pending (<?= $pendingOrders ?>)</a>
            <a href="<?= SITE_URL ?>/admin/menu_items.php?add=1" class="btn btn-ghost btn-full"><i class="fas fa-plus"></i> Add Menu Item</a>
            <a href="<?= SITE_URL ?>/admin/reports.php" class="btn btn-ghost btn-full"><i class="fas fa-chart-bar"></i> View Reports</a>
        </div>
    </div>
</div>
</div>

<!-- Revenue Chart + Top Items -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    <div class="card">
        <div class="card-header"><h3><i class="fas fa-chart-bar" style="color:var(--primary)"></i> Monthly Orders (Last 6 Months)</h3></div>
        <div class="card-body">
            <?php
            $maxCnt = max(array_column($monthlyData,'cnt') ?: [1]);
            ?>
            <div class="chart-bar-wrap">
                <?php foreach($monthlyData as $m): 
                    $h = round(($m['cnt']/$maxCnt)*100);
                ?>
                <div class="chart-bar-item">
                    <div class="chart-val"><?= $m['cnt'] ?></div>
                    <div class="chart-bar" style="height:<?= $h ?>px"></div>
                    <div class="chart-label"><?= $m['mo'] ?></div>
                </div>
                <?php endforeach; ?>
                <?php if(empty($monthlyData)): ?>
                <div style="color:var(--text-m);font-size:13px;margin:auto">No data yet</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3><i class="fas fa-fire" style="color:var(--accent)"></i> Top Selling Items</h3></div>
        <div class="card-body" style="padding:8px 0">
            <?php foreach($topItems as $i => $item): ?>
            <div style="display:flex;align-items:center;gap:12px;padding:10px 20px;border-bottom:1px solid var(--border)">
                <span style="font-weight:800;color:var(--text-l);font-size:18px;width:24px"><?= $i+1 ?></span>
                <?php if(!empty($item['image']) && str_starts_with($item['image'],'http')): ?>
                <img src="<?= htmlspecialchars($item['image']) ?>" class="food-img-preview" onerror="this.style.display='none'">
                <?php else: ?>
                <div style="width:46px;height:46px;border-radius:8px;background:var(--primary-l);display:flex;align-items:center;justify-content:center;font-size:20px">🍽️</div>
                <?php endif; ?>
                <div style="flex:1">
                    <div style="font-weight:600;font-size:13.5px"><?= htmlspecialchars($item['name']) ?></div>
                    <div style="color:var(--text-m);font-size:12px"><?= $item['qty'] ?> orders</div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($topItems)): ?><div class="empty-state"><p>No orders yet</p></div><?php endif; ?>
        </div>
    </div>

</div>

</div><!-- /main-content -->
</div><!-- /admin-body -->
<?php adminFoot(); ?>