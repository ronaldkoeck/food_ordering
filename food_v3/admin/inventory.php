<?php
require_once '../includes/config.php';
require_once 'layout.php';
if (!isLoggedIn() || !isAdmin() || !isset($_SESSION['admin_access_granted'])) redirect(SITE_URL . '/pages/admin_login.php');
$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_item'])) {
    $n  = $conn->escape_string(trim($_POST['item_name']??''));
    $q  = (float)($_POST['quantity']??0);
    $u  = $conn->escape_string(trim($_POST['unit']??''));
    $rl = (float)($_POST['reorder_level']??10);
    $cp = (float)($_POST['cost_per_unit']??0);
    $id = (int)($_POST['item_id']??0);
    if ($id) $conn->query("UPDATE inventory SET item_name='$n',quantity=$q,unit='$u',reorder_level=$rl,cost_per_unit=$cp WHERE id=$id");
    else     $conn->query("INSERT INTO inventory (item_name,quantity,unit,reorder_level,cost_per_unit) VALUES ('$n',$q,'$u',$rl,$cp)");
    $_SESSION['flash']=['type'=>'success','message'=>'Inventory updated!'];
    redirect(SITE_URL.'/admin/inventory.php');
}
if (isset($_GET['delete'])) { $conn->query("DELETE FROM inventory WHERE id=".(int)$_GET['delete']); redirect(SITE_URL.'/admin/inventory.php'); }

$editItem = isset($_GET['edit']) ? $conn->query("SELECT * FROM inventory WHERE id=".(int)$_GET['edit'])->fetch_assoc() : null;
$items    = $conn->query("SELECT * FROM inventory ORDER BY item_name")->fetch_all(MYSQLI_ASSOC);
$lowCount = count(array_filter($items, fn($i)=>$i['quantity']<=$i['reorder_level']));
$conn->close();
adminHead('Inventory');
?>
<body>
<?php adminSidebar('inv'); ?>
<div class="admin-body">
<?php adminTopbar('Inventory Management', $lowCount.' items low on stock'); ?>
<div class="main-content">
<?php if(isset($_SESSION['flash'])): ?><div class="alert alert-<?= $_SESSION['flash']['type'] ?>"><?= $_SESSION['flash']['message'] ?></div><?php unset($_SESSION['flash']); endif; ?>
<div class="page-header">
    <div><h2>Inventory</h2><p>Track stock levels and get reorder alerts</p></div>
    <a href="?add=1" class="btn btn-primary"><i class="fas fa-plus"></i> Add Item</a>
</div>
<?php if($lowCount>0): ?>
<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> <strong><?= $lowCount ?> items</strong> are at or below reorder level!</div>
<?php endif; ?>

<?php if(isset($_GET['add'])||$editItem): ?>
<div class="card" style="margin-bottom:20px;border:2px solid var(--primary)">
    <div class="card-header" style="background:var(--primary-l)">
        <h3 style="color:var(--primary)"><?= $editItem?'Edit':'Add' ?> Inventory Item</h3>
        <a href="inventory.php" class="btn btn-ghost btn-sm">✕ Cancel</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="item_id" value="<?= $editItem['id']??0 ?>">
            <div class="form-grid-3">
                <div class="form-group"><label class="form-label">Item Name *</label><input type="text" name="item_name" value="<?= htmlspecialchars($editItem['item_name']??'') ?>" required></div>
                <div class="form-group"><label class="form-label">Quantity *</label><input type="number" name="quantity" step="0.1" value="<?= $editItem['quantity']??'' ?>" required></div>
                <div class="form-group"><label class="form-label">Unit</label><input type="text" name="unit" value="<?= htmlspecialchars($editItem['unit']??'') ?>" placeholder="kg, liters, pieces..."></div>
                <div class="form-group"><label class="form-label">Reorder Level</label><input type="number" name="reorder_level" step="0.1" value="<?= $editItem['reorder_level']??10 ?>"></div>
                <div class="form-group"><label class="form-label">Cost per Unit (<?= CURRENCY ?>)</label><input type="number" name="cost_per_unit" step="0.01" value="<?= $editItem['cost_per_unit']??'' ?>"></div>
            </div>
            <button type="submit" name="save_item" class="btn btn-primary" style="margin-top:16px"><i class="fas fa-save"></i> Save</button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-boxes" style="color:var(--primary)"></i> Stock Levels</h3>
        <div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search..." data-search="#invBody"></div>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Item</th><th>Current Stock</th><th>Unit</th><th>Reorder Level</th><th>Stock Value</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="invBody">
            <?php foreach($items as $item):
                $low = $item['quantity'] <= $item['reorder_level'];
                $val = $item['quantity'] * ($item['cost_per_unit'] ?? 0);
            ?>
            <tr style="<?= $low?'background:#fffbeb':'' ?>">
                <td class="font-bold"><?= htmlspecialchars($item['item_name']) ?></td>
                <td>
                    <span style="font-size:18px;font-weight:800;color:<?= $low?'var(--accent)':'var(--primary)' ?>"><?= number_format($item['quantity'],1) ?></span>
                </td>
                <td style="color:var(--text-m)"><?= htmlspecialchars($item['unit']??'') ?></td>
                <td style="color:var(--text-m)"><?= number_format($item['reorder_level'],1) ?></td>
                <td class="font-bold"><?= $item['cost_per_unit'] ? CURRENCY.' '.number_format($val,0) : '—' ?></td>
                <td>
                    <?php if($low): ?><span class="badge badge-low">⚠️ Low Stock</span>
                    <?php else: ?><span class="badge badge-ok">✅ OK</span><?php endif; ?>
                </td>
                <td>
                    <div class="actions">
                        <a href="?edit=<?= $item['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?= $item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div></div>
<?php adminFoot(); ?>