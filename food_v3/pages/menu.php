<?php
$pageTitle = 'Menu';
require_once '../includes/config.php';

$conn = getDBConnection();

$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$where = "WHERE m.is_available = 1";
if ($categoryId > 0) $where .= " AND m.category_id = $categoryId";
if ($search) $where .= " AND (m.name LIKE '%$search%' OR m.name_sw LIKE '%$search%' OR m.name_fr LIKE '%$search%')";

$menuItems = $conn->query("SELECT m.*, c.name as cat_name, c.id as cid FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id $where ORDER BY m.is_featured DESC, m.id ASC")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT * FROM categories WHERE is_active=1")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$foodEmojis = ['Breakfast'=>'🍳','Lunch'=>'🍽️','Dinner'=>'🥩','Beverages'=>'☕','Snacks'=>'🥨','Desserts'=>'🍰'];

include '../includes/header.php';
?>


<!-- PAGE HERO -->
<div class="page-hero">
    <div class="container">
        <h1><?= t('menu') ?></h1>
        <p>Explore our wide range of delicious meals prepared by our expert chefs</p>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php"><?= t('home') ?></a>
            <span class="sep">/</span>
            <span><?= t('menu') ?></span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <!-- Search & Filter Bar -->
        <div class="search-filter-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" id="menuSearch" placeholder="<?= t('search') ?> food..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <select id="filterCategory" class="filter-select" onchange="filterByCat(this.value)">
                <option value=""><?= t('all_categories') ?></option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $categoryId == $cat['id'] ? 'selected' : '' ?>>
                    <?= getCategoryName($cat) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <select class="filter-select" id="filterPrice" onchange="filterByPrice(this.value)">
                <option value="">All Prices</option>
                <option value="0-500">Under KSh 500</option>
                <option value="500-1000">KSh 500 - 1,000</option>
                <option value="1000-2000">KSh 1,000 - 2,000</option>
                <option value="2000+">KSh 2,000+</option>
            </select>
            <span style="color:var(--text-light); font-size:14px; white-space:nowrap;">
                <strong><?= count($menuItems) ?></strong> items found
            </span>
        </div>

        <!-- Category Tabs -->
        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:30px;">
            <a href="?category=" class="btn btn-sm <?= !$categoryId ? 'btn-primary' : '' ?>" style="<?= !$categoryId ? '' : 'background:white; color:var(--text); border:2px solid var(--border);' ?>">
                All
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="?category=<?= $cat['id'] ?>" class="btn btn-sm <?= $categoryId == $cat['id'] ? 'btn-primary' : '' ?>" style="<?= $categoryId == $cat['id'] ? '' : 'background:white; color:var(--text); border:2px solid var(--border);' ?>">
                <?= getCategoryName($cat) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Menu Items -->
        <?php if (empty($menuItems)): ?>
        <div class="empty-state">
            <div class="empty-icon">🍽️</div>
            <h3>No items found</h3>
            <p>Try adjusting your search or filter criteria.</p>
            <a href="menu.php" class="btn btn-primary">View All Items</a>
        </div>
        <?php else: ?>
        <div class="food-grid" id="menuGrid">
            <?php foreach ($menuItems as $item): 
                $emoji = $foodEmojis[$item['cat_name']] ?? '🍽️';
            ?>
            <div class="food-card-wrapper" data-name="<?= strtolower($item['name']) ?>" data-category="<?= $item['category_id'] ?>" data-price="<?= $item['price'] ?>">
                <div class="food-card">
                    <div class="food-card-img">
                        <?php if (!empty($item['image']) && (str_starts_with($item['image'],'http') || file_exists('../assets/images/'.$item['image']))): ?>
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars(getMenuItemName($item)) ?>" loading="lazy" onerror="this.parentElement.innerHTML='<div class=food-placeholder><?= $emoji ?></div>'">
                        <?php else: ?>
                        <div class="food-placeholder"><?= $emoji ?></div>
                        <?php endif; ?>
                        <?php if ($item['is_featured']): ?>
                        <span class="food-badge featured">⭐ Featured</span>
                        <?php endif; ?>
                        <button class="food-fav" onclick="toggleFav(this, <?= $item['id'] ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="food-card-body">
                        <div class="food-meta">
                            <span class="food-category"><?= getCategoryName(['name'=>$item['cat_name']]) ?></span>
                            <div class="food-rating"><i class="fas fa-star"></i> 4.8</div>
                        </div>
                        <h3><?= getMenuItemName($item) ?></h3>
                        <p class="food-desc"><?= getMenuItemDesc($item) ?></p>
                        <div class="food-info">
                            <span><i class="fas fa-clock"></i> <?= $item['preparation_time'] ?> min</span>
                            <?php if ($item['calories']): ?>
                            <span><i class="fas fa-fire"></i> <?= $item['calories'] ?> cal</span>
                            <?php endif; ?>
                        </div>
                        <div class="food-footer">
                            <div class="food-price">
                                <?= CURRENCY ?> <?= number_format($item['price'], 2) ?>
                            </div>
                            <div style="display:flex; gap:6px;">
                                <a href="item_detail.php?id=<?= $item['id'] ?>" class="btn-add-cart" style="background:var(--bg); color:var(--text);">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if (isLoggedIn()): ?>
                                <button class="btn-add-cart" data-item="<?= $item['id'] ?>" 
                                    onclick="addToCart(<?= $item['id'] ?>, '<?= addslashes(getMenuItemName($item)) ?>', <?= $item['price'] ?>, '<?= $emoji ?>')">
                                    <i class="fas fa-cart-plus"></i> <?= t('add_to_cart') ?>
                                </button>
                                <?php else: ?>
                                <a href="login.php" class="btn-add-cart">
                                    <i class="fas fa-lock"></i> <?= t('login') ?>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
window.addToCartText = '<?= t("add_to_cart") ?>';

function filterByCat(catId) {
    const url = new URL(window.location.href);
    if (catId) url.searchParams.set('category', catId);
    else url.searchParams.delete('category');
    window.location.href = url.toString();
}

function filterByPrice(range) {
    const cards = document.querySelectorAll('.food-card-wrapper');
    cards.forEach(card => {
        const price = parseFloat(card.dataset.price);
        let show = true;
        if (range === '0-500') show = price < 500;
        else if (range === '500-1000') show = price >= 500 && price < 1000;
        else if (range === '1000-2000') show = price >= 1000 && price < 2000;
        else if (range === '2000+') show = price >= 2000;
        card.style.display = show ? '' : 'none';
    });
}

function toggleFav(btn, id) {
    btn.classList.toggle('active');
    btn.querySelector('i').classList.toggle('far');
    btn.querySelector('i').classList.toggle('fas');
}
</script>

<?php include '../includes/footer.php'; ?>
