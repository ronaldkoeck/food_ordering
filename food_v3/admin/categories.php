<?php
require_once '../includes/config.php';
require_once 'layout.php';
if (!isLoggedIn() || !isAdmin() || !isset($_SESSION['admin_access_granted'])) redirect(SITE_URL . '/pages/admin_login.php');
$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $n   = $conn->escape_string(trim($_POST['name']??''));
    $nsw = $conn->escape_string(trim($_POST['name_sw']??''));
    $nfr = $conn->escape_string(trim($_POST['name_fr']??''));
    $nde = $conn->escape_string(trim($_POST['name_de']??''));
    $nzh = $conn->escape_string(trim($_POST['name_zh']??''));
    $dsc = $conn->escape_string(trim($_POST['description']??''));
    if (isset($_POST['save_cat'])) {
        $id = (int)($_POST['cat_id']??0);
        if ($id) $conn->query("UPDATE categories SET name='$n',name_sw='$nsw',name_fr='$nfr',name_de='$nde',name_zh='$nzh',description='$dsc' WHERE id=$id");
        else $conn->query("INSERT INTO categories (name,name_sw,name_fr,name_de,name_zh,description) VALUES ('$n','$nsw','$nfr','$nde','$nzh','$dsc')");
        $_SESSION['flash']=['type'=>'success','message'=>'Category saved!'];
        redirect(SITE_URL.'/admin/categories.php');
    }
}
if (isset($_GET['delete'])) { $conn->query("UPDATE categories SET is_active=0 WHERE id=".(int)$_GET['delete']); redirect(SITE_URL.'/admin/categories.php'); }

$editCat = isset($_GET['edit']) ? $conn->query("SELECT * FROM categories WHERE id=".(int)$_GET['edit'])->fetch_assoc() : null;
$cats = $conn->query("SELECT c.*,COUNT(m.id) items FROM categories c LEFT JOIN menu_items m ON c.id=m.category_id GROUP BY c.id ORDER BY c.name")->fetch_all(MYSQLI_ASSOC);
$conn->close();
adminHead('Categories');
?>
<body>
<?php adminSidebar('cats'); ?>
<div class="admin-body">
<?php adminTopbar('Categories','Manage food categories'); ?>
<div class="main-content">
<?php if(isset($_SESSION['flash'])): ?><div class="alert alert-<?= $_SESSION['flash']['type'] ?>"><?= $_SESSION['flash']['message'] ?></div><?php unset($_SESSION['flash']); endif; ?>
<div class="page-header">
    <div><h2>Food Categories</h2><p>Organize your menu into categories</p></div>
    <a href="?add=1" class="btn btn-primary"><i class="fas fa-plus"></i> Add Category</a>
</div>

<?php if(isset($_GET['add'])||$editCat): ?>
<div class="card" style="margin-bottom:20px;border:2px solid var(--primary)">
    <div class="card-header" style="background:var(--primary-l)">
        <h3 style="color:var(--primary)"><?= $editCat?'Edit Category':'Add Category' ?></h3>
        <a href="categories.php" class="btn btn-ghost btn-sm">✕ Cancel</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="cat_id" value="<?= $editCat['id']??0 ?>">
            <div class="form-grid-3">
                <div class="form-group"><label class="form-label">English *</label><input type="text" name="name" value="<?= htmlspecialchars($editCat['name']??'') ?>" required></div>
                <div class="form-group"><label class="form-label">Kiswahili</label><input type="text" name="name_sw" value="<?= htmlspecialchars($editCat['name_sw']??'') ?>"></div>
                <div class="form-group"><label class="form-label">French</label><input type="text" name="name_fr" value="<?= htmlspecialchars($editCat['name_fr']??'') ?>"></div>
                <div class="form-group"><label class="form-label">German</label><input type="text" name="name_de" value="<?= htmlspecialchars($editCat['name_de']??'') ?>"></div>
                <div class="form-group"><label class="form-label">Chinese</label><input type="text" name="name_zh" value="<?= htmlspecialchars($editCat['name_zh']??'') ?>"></div>
                <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" value="<?= htmlspecialchars($editCat['description']??'') ?>"></div>
            </div>
            <button type="submit" name="save_cat" class="btn btn-primary" style="margin-top:16px"><i class="fas fa-save"></i> Save</button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-tags" style="color:var(--primary)"></i> All Categories</h3></div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Category</th><th>Kiswahili</th><th>French</th><th>Items</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach($cats as $c): ?>
            <tr>
                <td><span class="font-bold"><?= htmlspecialchars($c['name']) ?></span><br><span style="color:var(--text-m);font-size:11px"><?= htmlspecialchars($c['description']??'') ?></span></td>
                <td><?= htmlspecialchars($c['name_sw']??'—') ?></td>
                <td><?= htmlspecialchars($c['name_fr']??'—') ?></td>
                <td><span class="badge badge-customer"><?= $c['items'] ?> items</span></td>
                <td><span class="badge badge-<?= $c['is_active']?'active':'inactive' ?>"><?= $c['is_active']?'Active':'Inactive' ?></span></td>
                <td>
                    <div class="actions">
                        <a href="?edit=<?= $c['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Deactivate?')"><i class="fas fa-ban"></i></a>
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