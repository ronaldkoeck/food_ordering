<?php
require_once '../includes/config.php';
require_once 'layout.php';
if (!isLoggedIn() || !isAdmin() || !isset($_SESSION['admin_access_granted'])) redirect(SITE_URL . '/pages/admin_login.php');
$conn = getDBConnection();

// Toggle active
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE users SET is_active=NOT is_active WHERE id=$id AND role='customer'");
    redirect(SITE_URL.'/admin/users.php');
}

$users = $conn->query("SELECT u.*,(SELECT COUNT(*) FROM orders WHERE user_id=u.id) orders,(SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE user_id=u.id AND status='delivered') spent FROM users u ORDER BY u.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();
adminHead('Manage Users');
?>
<body>
<?php adminSidebar('users'); ?>
<div class="admin-body">
<?php adminTopbar('Customers', count($users).' registered users'); ?>
<div class="main-content">
<div class="page-header">
    <div><h2>Customer Management</h2><p>View and manage registered customers</p></div>
    <span style="background:var(--primary-l);color:var(--primary);padding:8px 16px;border-radius:8px;font-weight:700;font-size:13px"><?= count(array_filter($users,fn($u)=>$u['role']==='customer')) ?> Customers</span>
</div>
<div class="filter-row">
    <div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search users..." data-search="#usersBody"></div>
</div>
<div class="card">
    <div class="card-header"><h3><i class="fas fa-users" style="color:var(--primary)"></i> All Users</h3></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>User</th><th>Email</th><th>Phone</th><th>Role</th><th>Orders</th><th>Total Spent</th><th>Joined</th><th>Status</th><th>Action</th></tr></thead>
            <tbody id="usersBody">
            <?php foreach($users as $u): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:36px;height:36px;border-radius:50%;background:var(--primary-l);display:flex;align-items:center;justify-content:center;color:var(--primary);font-weight:800;font-size:14px;flex-shrink:0"><?= strtoupper(substr($u['full_name'],0,1)) ?></div>
                        <span class="font-bold"><?= htmlspecialchars($u['full_name']) ?></span>
                    </div>
                </td>
                <td style="color:var(--text-m);font-size:13px"><?= htmlspecialchars($u['email']) ?></td>
                <td style="color:var(--text-m);font-size:13px"><?= htmlspecialchars($u['phone']??'—') ?></td>
                <td><span class="badge badge-<?= $u['role'] ?>"><?= strtoupper($u['role']) ?></span></td>
                <td class="font-bold"><?= $u['orders'] ?></td>
                <td class="text-primary font-bold"><?= CURRENCY ?> <?= number_format($u['spent'],0) ?></td>
                <td style="color:var(--text-m);font-size:12px"><?= date('M d, Y',strtotime($u['created_at'])) ?></td>
                <td><span class="badge badge-<?= $u['is_active']?'active':'inactive' ?>"><?= $u['is_active']?'Active':'Inactive' ?></span></td>
                <td>
                    <?php if($u['role']!=='admin'): ?>
                    <a href="?toggle=<?= $u['id'] ?>" class="btn btn-ghost btn-sm" onclick="return confirm('Toggle status?')" title="<?= $u['is_active']?'Deactivate':'Activate' ?>">
                        <i class="fas fa-toggle-<?= $u['is_active']?'on text-primary':'off' ?>"></i>
                    </a>
                    <?php else: ?><span style="color:var(--text-l);font-size:12px">Protected</span><?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div></div>
<?php adminFoot(); ?>