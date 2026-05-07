<?php
require_once '../includes/config.php';
require_once 'layout.php';
if (!isLoggedIn() || !isAdmin() || !isset($_SESSION['admin_access_granted'])) redirect(SITE_URL . '/pages/admin_login.php');
$conn = getDBConnection();

if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE menu_items SET is_available=NOT is_available WHERE id=$id");
    redirect(SITE_URL.'/admin/menu_items.php');
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM menu_items WHERE id=$id");
    $_SESSION['flash']=['type'=>'success','message'=>'Item deleted.'];
    redirect(SITE_URL.'/admin/menu_items.php');
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $n   = $conn->escape_string(trim($_POST['name']??''));
    $nsw = $conn->escape_string(trim($_POST['name_sw']??''));
    $nfr = $conn->escape_string(trim($_POST['name_fr']??''));
    $nde = $conn->escape_string(trim($_POST['name_de']??''));
    $nzh = $conn->escape_string(trim($_POST['name_zh']??''));
    $cat = (int)($_POST['category_id']??0);
    $prc = (float)($_POST['price']??0);
    $dsc = $conn->escape_string(trim($_POST['description']??''));
    $img = $conn->escape_string(trim($_POST['image_url']??''));
    $pt  = (int)($_POST['preparation_time']??20);
    $cal = (int)($_POST['calories']??0);
    $ft  = isset($_POST['is_featured'])?1:0;
    $av  = isset($_POST['is_available'])?1:0;

    if (isset($_POST['save_item'])) {
        $id = (int)($_POST['item_id']??0);
        if ($id) {
            $conn->query("UPDATE menu_items SET category_id=$cat,name='$n',name_sw='$nsw',name_fr='$nfr',name_de='$nde',name_zh='$nzh',description='$dsc',price=$prc,image='$img',preparation_time=$pt,calories=$cal,is_featured=$ft,is_available=$av WHERE id=$id");
            $_SESSION['flash']=['type'=>'success','message'=>"\"$n\" updated!"];
        } else {
            $conn->query("INSERT INTO menu_items (category_id,name,name_sw,name_fr,name_de,name_zh,description,price,image,preparation_time,calories,is_featured,is_available) VALUES ($cat,'$n','$nsw','$nfr','$nde','$nzh','$dsc',$prc,'$img',$pt,$cal,$ft,$av)");
            $_SESSION['flash']=['type'=>'success','message'=>"\"$n\" added to menu!"];
        }
        redirect(SITE_URL.'/admin/menu_items.php');
    }
}

$editItem = null;
if (isset($_GET['edit'])) $editItem = $conn->query("SELECT * FROM menu_items WHERE id=".(int)$_GET['edit'])->fetch_assoc();
$showForm = isset($_GET['add']) || $editItem;

$catFilter = (int)($_GET['cat']??0);
$wCat = $catFilter ? "WHERE m.category_id=$catFilter" : "";
$items = $conn->query("SELECT m.*,c.name cat_name FROM menu_items m LEFT JOIN categories c ON m.category_id=c.id $wCat ORDER BY c.name,m.name")->fetch_all(MYSQLI_ASSOC);
$cats  = $conn->query("SELECT * FROM categories WHERE is_active=1 ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$conn->close();

adminHead('Menu Items');
?>
<body>
<?php adminSidebar('menu'); ?>
<div class="admin-body">
<?php adminTopbar('Menu Items', count($items).' items in menu'); ?>
<div class="main-content">

<?php if(isset($_SESSION['flash'])): ?>
<div class="alert alert-<?= $_SESSION['flash']['type'] ?>"><?= $_SESSION['flash']['message'] ?></div>
<?php unset($_SESSION['flash']); endif; ?>

<div class="page-header">
    <div><h2>Menu Items</h2><p>Manage your restaurant's food and drink offerings</p></div>
    <a href="?add=1" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Item</a>
</div>

<!-- Add / Edit Form -->
<?php if($showForm): ?>
<div class="card" style="margin-bottom:20px;border:2px solid var(--primary)">
    <div class="card-header" style="background:var(--primary-l)">
        <h3 style="color:var(--primary)"><i class="fas fa-<?= $editItem?'edit':'plus' ?>"></i> <?= $editItem?'Edit Item: '.htmlspecialchars($editItem['name']):'Add New Menu Item' ?></h3>
        <a href="menu_items.php" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Cancel</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="item_id" value="<?= $editItem['id'] ?? 0 ?>">
            <div class="form-grid-3">
                <div class="form-group"><label class="form-label">Name (English) *</label><input type="text" name="name" value="<?= htmlspecialchars($editItem['name']??'') ?>" required placeholder="e.g. Grilled Chicken"></div>
                <div class="form-group"><label class="form-label">Kiswahili Name</label><input type="text" name="name_sw" value="<?= htmlspecialchars($editItem['name_sw']??'') ?>" placeholder="Jina la Kiswahili"></div>
                <div class="form-group"><label class="form-label">French Name</label><input type="text" name="name_fr" value="<?= htmlspecialchars($editItem['name_fr']??'') ?>"></div>
                <div class="form-group"><label class="form-label">German Name</label><input type="text" name="name_de" value="<?= htmlspecialchars($editItem['name_de']??'') ?>"></div>
                <div class="form-group"><label class="form-label">Chinese Name</label><input type="text" name="name_zh" value="<?= htmlspecialchars($editItem['name_zh']??'') ?>"></div>
                <div class="form-group"><label class="form-label">Category *</label>
                    <select name="category_id" required>
                        <option value="">Select category...</option>
                        <?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>" <?= ($editItem['category_id']??0)==$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Price (<?= CURRENCY ?>) *</label><input type="number" name="price" step="0.01" value="<?= $editItem['price']??'' ?>" required placeholder="0.00"></div>
                <div class="form-group"><label class="form-label">Prep Time (minutes)</label><input type="number" name="preparation_time" value="<?= $editItem['preparation_time']??20 ?>"></div>
                <div class="form-group"><label class="form-label">Calories</label><input type="number" name="calories" value="<?= $editItem['calories']??'' ?>" placeholder="Optional"></div>
            </div>
            <div class="form-group" style="margin-top:12px"><label class="form-label">Description</label><textarea name="description" placeholder="Describe this dish..."><?= htmlspecialchars($editItem['description']??'') ?></textarea></div>
            <div class="form-group" style="margin-top:12px">
                <label class="form-label">Image URL (Unsplash or any direct image link)</label>
                <input type="text" name="image_url" id="imageUrlInput" value="<?= htmlspecialchars($editItem['image']??'') ?>" placeholder="https://images.unsplash.com/photo-...?w=600&q=80" oninput="previewImg(this.value)">
                <div style="display:flex;gap:12px;margin-top:8px;flex-wrap:wrap">
                    <img id="imgPreview" src="<?= htmlspecialchars($editItem['image']??'') ?>" style="width:80px;height:80px;border-radius:8px;object-fit:cover;border:2px solid var(--border);<?= empty($editItem['image'])?'display:none':'' ?>" onerror="this.style.display='none'">
                    <div style="font-size:12px;color:var(--text-m);padding-top:4px">
                        <p><strong>Tip:</strong> Paste any Unsplash URL like:<br>
                        <code style="background:#f1f5f9;padding:2px 6px;border-radius:4px;font-size:11px">https://images.unsplash.com/photo-XXXXXX?w=600&q=80</code></p>
                        <p style="margin-top:4px">Or search free images at <a href="https://unsplash.com" target="_blank" style="color:var(--primary)">unsplash.com</a></p>
                    </div>
                </div>
            </div>
            <div style="display:flex;gap:20px;margin-top:16px">
                <label class="form-check"><input type="checkbox" name="is_featured" <?= ($editItem['is_featured']??0)?'checked':'' ?>> ⭐ Featured on Homepage</label>
                <label class="form-check"><input type="checkbox" name="is_available" <?= ($editItem['is_available']??1)?'checked':'' ?>> ✅ Available to Order</label>
            </div>
            <div style="margin-top:20px;display:flex;gap:10px">
                <button type="submit" name="save_item" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> <?= $editItem?'Update Item':'Add Item' ?></button>
                <a href="menu_items.php" class="btn btn-ghost btn-lg">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Category Filter -->
<div class="filter-row">
    <div class="search-box"><i class="fas fa-search"></i><input type="text" placeholder="Search items..." data-search="#menuBody"></div>
    <a href="menu_items.php" class="status-tab <?= !$catFilter?'active':'' ?>">All</a>
    <?php foreach($cats as $c): ?>
    <a href="?cat=<?= $c['id'] ?>" class="status-tab <?= $catFilter===$c['id']?'active':'' ?>"><?= htmlspecialchars($c['name']) ?></a>
    <?php endforeach; ?>
</div>

<!-- Items Table -->
<div class="card">
    <div class="card-header"><h3><i class="fas fa-utensils" style="color:var(--primary)"></i> Menu Items (<?= count($items) ?>)</h3></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Photo</th><th>Name</th><th>Category</th><th>Price</th><th>Prep</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="menuBody">
            <?php foreach($items as $item): ?>
            <tr>
                <td>
                    <?php if(!empty($item['image']) && str_starts_with($item['image'],'http')): ?>
                    <img src="<?= htmlspecialchars($item['image']) ?>" class="admin-table food-thumb" onerror="this.outerHTML='<div class=food-thumb-placeholder>🍽️</div>'">
                    <?php else: ?><div class="food-thumb-placeholder">🍽️</div><?php endif; ?>
                </td>
                <td>
                    <div class="font-bold"><?= htmlspecialchars($item['name']) ?></div>
                    <div style="font-size:11px;color:var(--text-m)"><?= htmlspecialchars(mb_substr($item['description']??'',0,45)) ?>...</div>
                </td>
                <td><span class="badge badge-customer"><?= htmlspecialchars($item['cat_name']??'—') ?></span></td>
                <td class="font-bold text-primary"><?= CURRENCY ?> <?= number_format($item['price'],0) ?></td>
                <td style="color:var(--text-m)"><?= $item['preparation_time'] ?> min</td>
                <td><?= $item['is_featured'] ? '<span class="badge badge-delivered">⭐ Yes</span>' : '<span style="color:var(--text-l)">No</span>' ?></td>
                <td>
                    <a href="?toggle=<?= $item['id'] ?>" class="badge <?= $item['is_available']?'badge-available':'badge-unavailable' ?>" style="cursor:pointer" title="Click to toggle">
                        <?= $item['is_available'] ? '✅ Available' : '❌ Unavailable' ?>
                    </a>
                </td>
                <td>
                    <div class="actions">
                        <a href="?edit=<?= $item['id'] ?>" class="btn btn-info btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?= $item['id'] ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Delete \'<?= addslashes($item['name']) ?>\'?')"><i class="fas fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div></div>
<script>
function previewImg(url) {
    const img = document.getElementById('imgPreview');
    if (url) { img.src = url; img.style.display = 'block'; }
    else img.style.display = 'none';
}
</script>
<?php adminFoot(); ?>