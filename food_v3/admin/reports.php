<?php
require_once '../includes/config.php';
require_once 'layout.php';
if (!isLoggedIn() || !isAdmin() || !isset($_SESSION['admin_access_granted'])) redirect(SITE_URL . '/pages/admin_login.php');
$conn = getDBConnection();

$totalRev    = $conn->query("SELECT COALESCE(SUM(total_amount),0) t FROM orders WHERE status='delivered'")->fetch_assoc()['t'];
$totalOrders = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$delivered   = $conn->query("SELECT COUNT(*) c FROM orders WHERE status='delivered'")->fetch_assoc()['c'];
$cancelled   = $conn->query("SELECT COUNT(*) c FROM orders WHERE status='cancelled'")->fetch_assoc()['c'];
$avgOrder    = $conn->query("SELECT COALESCE(AVG(total_amount),0) a FROM orders WHERE status='delivered'")->fetch_assoc()['a'];
$totalCust   = $conn->query("SELECT COUNT(*) c FROM users WHERE role='customer'")->fetch_assoc()['c'];

$topItems    = $conn->query("SELECT m.name,m.image,SUM(oi.quantity) qty,SUM(oi.subtotal) rev FROM order_items oi JOIN menu_items m ON oi.menu_item_id=m.id GROUP BY m.id ORDER BY qty DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);
$monthly     = $conn->query("SELECT DATE_FORMAT(created_at,'%b %Y') mo, DATE_FORMAT(created_at,'%Y-%m') ym, COUNT(*) orders, COALESCE(SUM(total_amount),0) rev FROM orders GROUP BY DATE_FORMAT(created_at,'%Y-%m') ORDER BY ym DESC LIMIT 12")->fetch_all(MYSQLI_ASSOC);
$payMethods  = $conn->query("SELECT payment_method, COUNT(*) cnt, COALESCE(SUM(total_amount),0) total FROM orders GROUP BY payment_method")->fetch_all(MYSQLI_ASSOC);
$delivTypes  = $conn->query("SELECT delivery_type, COUNT(*) cnt FROM orders GROUP BY delivery_type")->fetch_all(MYSQLI_ASSOC);
$topCats     = $conn->query("SELECT c.name, COUNT(oi.id) cnt, SUM(oi.subtotal) rev FROM order_items oi JOIN menu_items m ON oi.menu_item_id=m.id JOIN categories c ON m.category_id=c.id GROUP BY c.id ORDER BY cnt DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$delivRate = $totalOrders > 0 ? round($delivered/$totalOrders*100) : 0;
adminHead('Reports');
?>
<body>
<?php adminSidebar('reports'); ?>
<div class="admin-body">
<?php adminTopbar('Reports & Analytics', 'Generated '.date('M d, Y H:i')); ?>
<div class="main-content">

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7"><i class="fas fa-coins" style="color:#16a34a"></i></div>
        <div><div class="stat-value" style="font-size:20px"><?= CURRENCY ?> <?= number_format($totalRev,0) ?></div><div class="stat-label">Total Revenue</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe"><i class="fas fa-receipt" style="color:#3b82f6"></i></div>
        <div><div class="stat-value"><?= $totalOrders ?></div><div class="stat-label">Total Orders</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#ede9fe"><i class="fas fa-users" style="color:#7c3aed"></i></div>
        <div><div class="stat-value"><?= $totalCust ?></div><div class="stat-label">Customers</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#d1fae5"><i class="fas fa-chart-line" style="color:#16a34a"></i></div>
        <div><div class="stat-value" style="font-size:20px"><?= CURRENCY ?> <?= number_format($avgOrder,0) ?></div><div class="stat-label">Avg Order Value</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7"><i class="fas fa-check-circle" style="color:#16a34a"></i></div>
        <div><div class="stat-value"><?= $delivRate ?>%</div><div class="stat-label">Delivery Rate</div><div class="stat-change up"><?= $delivered ?> delivered</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2"><i class="fas fa-times-circle" style="color:#ef4444"></i></div>
        <div><div class="stat-value"><?= $cancelled ?></div><div class="stat-label">Cancelled</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">

    <!-- Monthly Revenue -->
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-chart-bar" style="color:var(--primary)"></i> Monthly Revenue</h3></div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>Month</th><th>Orders</th><th>Revenue</th><th>Avg/Order</th></tr></thead>
                <tbody>
                <?php foreach($monthly as $m): ?>
                <tr>
                    <td class="font-bold"><?= $m['mo'] ?></td>
                    <td><?= $m['orders'] ?></td>
                    <td class="text-primary font-bold"><?= CURRENCY ?> <?= number_format($m['rev'],0) ?></td>
                    <td style="color:var(--text-m)"><?= CURRENCY ?> <?= $m['orders']>0?number_format($m['rev']/$m['orders'],0):'0' ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($monthly)): ?><tr><td colspan="4" style="text-align:center;color:var(--text-m);padding:30px">No data yet</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payment + Delivery Breakdown -->
    <div style="display:flex;flex-direction:column;gap:16px">
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-credit-card" style="color:var(--primary)"></i> Payment Methods</h3></div>
            <div class="card-body" style="padding:16px">
                <?php foreach($payMethods as $p):
                    $pct = $totalOrders>0?round($p['cnt']/$totalOrders*100):0;
                ?>
                <div style="margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;margin-bottom:4px">
                        <span style="text-transform:uppercase"><?= $p['payment_method'] ?></span>
                        <span><?= $p['cnt'] ?> orders &bull; <?= CURRENCY ?> <?= number_format($p['total'],0) ?></span>
                    </div>
                    <div style="height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden">
                        <div style="height:100%;width:<?= $pct ?>%;background:var(--primary);border-radius:4px"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3><i class="fas fa-truck" style="color:var(--primary)"></i> Delivery Types</h3></div>
            <div class="card-body" style="padding:16px">
                <?php foreach($delivTypes as $d):
                    $pct = $totalOrders>0?round($d['cnt']/$totalOrders*100):0;
                    $icons=['room_service'=>'🛏️','table'=>'🪑','takeaway'=>'🥡'];
                ?>
                <div style="margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;margin-bottom:4px">
                        <span><?= $icons[$d['delivery_type']]??'' ?> <?= ucfirst(str_replace('_',' ',$d['delivery_type'])) ?></span>
                        <span><?= $d['cnt'] ?> (<?= $pct ?>%)</span>
                    </div>
                    <div style="height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden">
                        <div style="height:100%;width:<?= $pct ?>%;background:#3b82f6;border-radius:4px"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Top Items + Categories -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-fire" style="color:var(--accent)"></i> Top Selling Items</h3></div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead><tr><th>#</th><th>Item</th><th>Qty Sold</th><th>Revenue</th></tr></thead>
                <tbody>
                <?php foreach($topItems as $i=>$item): ?>
                <tr>
                    <td style="font-weight:900;font-size:18px;color:var(--text-l)"><?= $i+1 ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <?php if(!empty($item['image'])&&str_starts_with($item['image'],'http')): ?>
                            <img src="<?= htmlspecialchars($item['image']) ?>" style="width:36px;height:36px;border-radius:6px;object-fit:cover" onerror="this.style.display='none'">
                            <?php endif; ?>
                            <span class="font-bold"><?= htmlspecialchars($item['name']) ?></span>
                        </div>
                    </td>
                    <td class="font-bold"><?= $item['qty'] ?></td>
                    <td class="text-primary font-bold"><?= CURRENCY ?> <?= number_format($item['rev'],0) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-tags" style="color:var(--primary)"></i> Sales by Category</h3></div>
        <div class="card-body">
            <?php 
            $maxCat = max(array_column($topCats,'cnt') ?: [1]);
            foreach($topCats as $c):
                $pct = round($c['cnt']/$maxCat*100);
            ?>
            <div style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;font-size:13px;font-weight:700;margin-bottom:5px">
                    <span><?= htmlspecialchars($c['name']) ?></span>
                    <span class="text-primary"><?= CURRENCY ?> <?= number_format($c['rev'],0) ?></span>
                </div>
                <div style="height:8px;background:#f1f5f9;border-radius:4px;overflow:hidden">
                    <div style="height:100%;width:<?= $pct ?>%;background:linear-gradient(90deg,var(--primary),#34d399);border-radius:4px"></div>
                </div>
                <div style="font-size:11px;color:var(--text-m);margin-top:2px"><?= $c['cnt'] ?> items sold</div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</div></div>
<?php adminFoot(); ?>