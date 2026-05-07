<?php
require_once '../includes/config.php';
require_once 'layout.php';
if (!isLoggedIn() || !isAdmin() || !isset($_SESSION['admin_access_granted'])) redirect(SITE_URL . '/pages/admin_login.php');
$conn = getDBConnection();

// Actions
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $o  = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
    if ($o) {
        $conn->query("UPDATE orders SET status='confirmed',estimated_time=30 WHERE id=$id");
        $conn->query("INSERT INTO notifications (user_id,title,message,type) VALUES ({$o['user_id']},'Order Confirmed ✅','Your order {$o['order_number']} is confirmed! We are preparing your food.','order')");
        $_SESSION['flash'] = ['type'=>'success','message'=>'Order approved and customer notified!'];
    }
    redirect(SITE_URL . '/admin/orders.php');
}

// Approve payment manually
if (isset($_GET['approve_payment'])) {
    $id = (int)$_GET['approve_payment'];
    $o  = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
    if ($o) {
        $conn->query("UPDATE orders SET payment_status='paid', status='confirmed' WHERE id=$id");
        $conn->query("UPDATE payments SET status='paid' WHERE order_id=$id");
        $amt = number_format($o['total_amount'], 2);
        $msg = $conn->escape_string("Your payment of KSh $amt for order {$o['order_number']} has been approved! Your order is now confirmed.");
        $conn->query("INSERT INTO notifications (user_id,title,message,type) VALUES ({$o['user_id']},'Payment Approved ✅','$msg','payment')");
        $_SESSION['flash'] = ['type'=>'success','message'=>'Payment approved and order confirmed!'];
    }
    redirect(SITE_URL . '/admin/orders.php');
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
    $id      = (int)$_POST['order_id'];
    $status  = sanitize($_POST['status']);
    $note    = sanitize($_POST['admin_notes'] ?? '');
    $eta     = (int)($_POST['estimated_time'] ?? 30);
    $conn->query("UPDATE orders SET status='$status',admin_notes='$note',estimated_time=$eta WHERE id=$id");
    $o = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
    if ($o) {
        $msgs = [
            'confirmed' => "Your order {$o['order_number']} is confirmed! Estimated: {$eta} min.",
            'preparing' => "Your order {$o['order_number']} is being prepared by our chefs! 👨‍🍳",
            'ready'     => "Your order {$o['order_number']} is ready and will be delivered shortly! 🔔",
            'delivered' => "Your order {$o['order_number']} has been delivered. Enjoy your meal! 😋",
            'cancelled' => "Your order {$o['order_number']} was cancelled." . ($note ? " Reason: $note" : ''),
        ];
        $titles = ['confirmed'=>'Order Confirmed ✅','preparing'=>'Being Prepared 👨‍🍳','ready'=>'Order Ready 🔔','delivered'=>'Delivered 😋','cancelled'=>'Order Cancelled ❌'];
        if (isset($msgs[$status])) {
            $t = $conn->escape_string($titles[$status]);
            $m = $conn->escape_string($msgs[$status]);
            $conn->query("INSERT INTO notifications (user_id,title,message,type) VALUES ({$o['user_id']},'$t','$m','order')");
        }
    }
    $_SESSION['flash'] = ['type'=>'success','message'=>'Order updated and customer notified!'];
    redirect(SITE_URL . '/admin/orders.php' . (isset($_GET['view']) ? '?view='.(int)$_GET['view'] : ''));
}

// Filters
$sf   = sanitize($_GET['status'] ?? '');
$date = sanitize($_GET['date'] ?? '');
$w    = "WHERE 1=1";
if ($sf)   $w .= " AND o.status='$sf'";
if ($date) $w .= " AND DATE(o.created_at)='$date'";

$orders = $conn->query("SELECT o.*,u.full_name,u.email,u.phone FROM orders o JOIN users u ON o.user_id=u.id $w ORDER BY o.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// View single order
$viewOrder = null; $viewItems = [];
if (isset($_GET['view'])) {
    $vid = (int)$_GET['view'];
    $viewOrder = $conn->query("SELECT o.*,u.full_name,u.email,u.phone FROM orders o JOIN users u ON o.user_id=u.id WHERE o.id=$vid")->fetch_assoc();
    if ($viewOrder) $viewItems = $conn->query("SELECT oi.*,m.name,m.image FROM order_items oi JOIN menu_items m ON oi.menu_item_id=m.id WHERE oi.order_id=$vid")->fetch_all(MYSQLI_ASSOC);
}
$conn->close();

$counts = [];
foreach ($orders as $o) $counts[$o['status']] = ($counts[$o['status']] ?? 0) + 1;
$allStatuses = ['pending','confirmed','preparing','ready','delivered','cancelled'];

adminHead('Manage Orders');
?>
<body>
<?php adminSidebar('orders'); ?>
<div class="admin-body">
<?php adminTopbar('Manage Orders', count($orders) . ' orders found'); ?>
<div class="main-content">

<?php if(isset($_SESSION['flash'])): ?>
<div class="alert alert-<?= $_SESSION['flash']['type'] ?>"><?= $_SESSION['flash']['message'] ?></div>
<?php unset($_SESSION['flash']); endif; ?>

<!-- Status Tabs -->
<div class="status-tabs">
    <a href="orders.php" class="status-tab <?= !$sf?'active':'' ?>">All (<?= count($orders) ?>)</a>
    <?php foreach($allStatuses as $s): ?>
    <a href="orders.php?status=<?= $s ?><?= $date?'&date='.$date:'' ?>" class="status-tab <?= $sf===$s?'active':'' ?>"><?= ucfirst($s) ?> (<?= $counts[$s] ?? 0 ?>)</a>
    <?php endforeach; ?>
</div>

<!-- Filters -->
<div class="filter-row">
    <div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search orders..." data-search="#ordersBody"></div>
    <input type="date" value="<?= $date ?>" onchange="location='orders.php?<?= $sf?'status='.$sf.'&':'' ?>date='+this.value" style="padding:9px 12px;border:1.5px solid var(--border);border-radius:8px;font-family:inherit;font-size:13px">
    <?php if($sf||$date): ?><a href="orders.php" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Clear</a><?php endif; ?>
    <span style="margin-left:auto;color:var(--text-m);font-size:12px"><?= date('D M d, Y') ?></span>
</div>

<!-- View Order Detail Panel -->
<?php if ($viewOrder): 
    $steps = ['pending','confirmed','preparing','ready','delivered'];
    $curIdx = array_search($viewOrder['status'], $steps);
    if ($curIdx === false) $curIdx = -1;
?>
<div class="card" style="margin-bottom:20px;border:2px solid var(--primary)">
    <div class="card-header" style="background:var(--primary-l)">
        <h3 style="color:var(--primary)"><i class="fas fa-receipt"></i> Order: <?= $viewOrder['order_number'] ?> &nbsp; <span class="badge badge-<?= $viewOrder['status'] ?>"><?= ucfirst($viewOrder['status']) ?></span></h3>
        <a href="orders.php<?= $sf?'?status='.$sf:'' ?>" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Close</a>
    </div>
    <div class="card-body">

        <!-- Progress Tracker -->
        <div class="order-tracker">
            <?php foreach($steps as $i=>$step): 
                $done    = $i < $curIdx;
                $current = $i === $curIdx;
                $cls     = $done ? 'done' : ($current ? 'current' : '');
            ?>
            <div class="tracker-step <?= $cls ?>">
                <div class="tracker-dot"><i class="fas fa-<?= $done?'check':($current?'circle-dot':'circle') ?>"></i></div>
                <div class="tracker-label"><?= ucfirst($step) ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="order-detail-grid">
            <div>
                <div class="detail-section">
                    <h4>Customer Details</h4>
                    <div class="detail-row"><span>Name</span><span><?= htmlspecialchars($viewOrder['full_name']) ?></span></div>
                    <div class="detail-row"><span>Email</span><span><?= htmlspecialchars($viewOrder['email']) ?></span></div>
                    <div class="detail-row"><span>Phone</span><span><?= htmlspecialchars($viewOrder['phone'] ?? 'N/A') ?></span></div>
                    <div class="detail-row"><span>Delivery</span><span><?= ucfirst(str_replace('_',' ',$viewOrder['delivery_type'])) ?></span></div>
                    <div class="detail-row"><span>Location</span><span><?= htmlspecialchars($viewOrder['delivery_location'] ?? 'N/A') ?></span></div>
                    <div class="detail-row"><span>Payment</span><span><?= strtoupper($viewOrder['payment_method']) ?></span></div>
                    <div class="detail-row"><span>Pay Status</span>
                        <span>
                        <?php if($viewOrder['payment_status']==='paid'): ?>
                        <span class="badge badge-delivered">💚 Paid</span>
                        <?php elseif($viewOrder['payment_method']==='mpesa'): ?>
                        <span class="badge badge-pending">⏳ Awaiting Payment</span>
                        &nbsp;<a href="orders.php?approve_payment=<?= $viewOrder['id'] ?>" class="btn btn-sm btn-primary" onclick="return confirm('Approve this M-Pesa payment?')"><i class="fas fa-money-bill-wave"></i> Approve Payment</a>
                        <?php else: ?>
                        <span class="badge badge-pending">Cash on Delivery</span>
                        <?php endif; ?>
                        </span>
                    </div>
                    <div class="detail-row"><span>Ordered</span><span><?= date('M d Y, H:i', strtotime($viewOrder['created_at'])) ?></span></div>
                    <?php if($viewOrder['special_instructions']): ?>
                    <div class="detail-row"><span>Notes</span><span><?= htmlspecialchars($viewOrder['special_instructions']) ?></span></div>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <div class="detail-section">
                    <h4>Order Items</h4>
                    <div class="order-items-list">
                        <?php foreach($viewItems as $item): ?>
                        <div class="order-item-row">
                            <?php if(!empty($item['image']) && str_starts_with($item['image'],'http')): ?>
                            <img src="<?= htmlspecialchars($item['image']) ?>" class="order-item-img" style="width:40px;height:40px;border-radius:6px;object-fit:cover" onerror="this.style.display='none'">
                            <?php else: ?><div style="width:40px;height:40px;border-radius:6px;background:var(--primary-l);display:flex;align-items:center;justify-content:center">🍽️</div><?php endif; ?>
                            <div style="flex:1;font-size:13px">
                                <div class="font-bold"><?= htmlspecialchars($item['name']) ?></div>
                                <div style="color:var(--text-m)"><?= CURRENCY ?> <?= number_format($item['unit_price'],0) ?> x <?= $item['quantity'] ?></div>
                            </div>
                            <div class="font-bold text-primary"><?= CURRENCY ?> <?= number_format($item['subtotal'],0) ?></div>
                        </div>
                        <?php endforeach; ?>
                        <div class="order-total-row">
                            <span>Total</span>
                            <span><?= CURRENCY ?> <?= number_format($viewOrder['total_amount'],2) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Form -->
        <div class="divider"></div>
        <h4 style="font-size:14px;font-weight:700;margin-bottom:12px">Update Order Status</h4>
        <form method="POST" action="orders.php?view=<?= $viewOrder['id'] ?>">
            <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">New Status</label>
                    <select name="status">
                        <?php foreach($allStatuses as $s): ?><option value="<?= $s ?>" <?= $viewOrder['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Estimated Time (min)</label>
                    <input type="number" name="estimated_time" value="<?= $viewOrder['estimated_time'] ?? 30 ?>">
                </div>
                <div class="form-group full">
                    <label class="form-label">Admin Note (shown to customer on cancellation)</label>
                    <input type="text" name="admin_notes" value="<?= htmlspecialchars($viewOrder['admin_notes'] ?? '') ?>" placeholder="Optional note...">
                </div>
            </div>
            <button type="submit" name="update_status" class="btn btn-primary"><i class="fas fa-save"></i> Update &amp; Notify Customer</button>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Orders Table -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list" style="color:var(--primary)"></i> Orders List</h3>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Order #</th><th>Customer</th><th>Items</th><th>Amount</th><th>Delivery</th><th>Payment</th><th>Pay Status</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="ordersBody">
            <?php foreach($orders as $o): ?>
            <tr>
                <td class="font-bold"><?= $o['order_number'] ?></td>
                <td>
                    <div class="font-bold" style="font-size:13px"><?= htmlspecialchars($o['full_name']) ?></div>
                    <div style="color:var(--text-m);font-size:11px"><?= htmlspecialchars($o['email']) ?></div>
                </td>
                <td style="color:var(--text-m)"><?= $o['delivery_type'] === 'room_service' ? '🛏️' : ($o['delivery_type']==='table'?'🪑':'🥡') ?> <?= ucfirst(str_replace('_',' ',$o['delivery_type'])) ?><?= $o['delivery_location']?' #'.htmlspecialchars($o['delivery_location']):'' ?></td>
                <td class="font-bold text-primary"><?= CURRENCY ?> <?= number_format($o['total_amount'],0) ?></td>
                <td style="font-size:12px;text-transform:uppercase;font-weight:600"><?= $o['payment_method'] ?></td>
                <td style="color:var(--text-m);font-size:12px"><?= date('M d, H:i',strtotime($o['created_at'])) ?></td>
                <td><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                <td>
                    <?php if($o['payment_method']==='mpesa'): ?>
                        <?php if($o['payment_status']==='paid'): ?>
                        <span class="badge badge-delivered">💚 Paid</span>
                        <?php else: ?>
                        <span class="badge badge-pending">⏳ Pending</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span style="color:var(--text-m);font-size:12px"><?= strtoupper($o['payment_method']) ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="actions">
                        <a href="orders.php?view=<?= $o['id'] ?><?= $sf?'&status='.$sf:'' ?>" class="btn btn-info btn-sm" title="View Details"><i class="fas fa-eye"></i></a>
                        <?php if($o['status']==='pending'): ?>
                        <a href="orders.php?approve=<?= $o['id'] ?>" class="btn btn-primary btn-sm" title="Approve Order" onclick="return confirm('Approve this order?')"><i class="fas fa-check"></i></a>
                        <?php endif; ?>
                        <?php if($o['payment_method']==='mpesa' && $o['payment_status']!=='paid'): ?>
                        <a href="orders.php?approve_payment=<?= $o['id'] ?>" class="btn btn-sm" style="background:#dcfce7;color:#16a34a" title="Approve Payment" onclick="return confirm('Approve M-Pesa payment for this order?')"><i class="fas fa-money-bill-wave"></i></a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($orders)): ?>
            <tr><td colspan="9"><div class="empty-state"><div class="empty-icon">📋</div><h3>No orders found</h3></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div></div>
<?php adminFoot(); ?>