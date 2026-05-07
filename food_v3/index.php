<?php
$pageTitle = 'Home';
require_once 'includes/config.php';

$conn = getDBConnection();

// Fetch featured items
$featuredItems = $conn->query("SELECT m.*, c.name as cat_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id WHERE m.is_featured = 1 AND m.is_available = 1 LIMIT 8")->fetch_all(MYSQLI_ASSOC);

// Fetch categories with item count
$categories = $conn->query("SELECT c.*, COUNT(m.id) as item_count FROM categories c LEFT JOIN menu_items m ON c.id = m.category_id AND m.is_available=1 WHERE c.is_active=1 GROUP BY c.id")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$catIcons = [1=>'☀️', 2=>'🍛', 3=>'🌙', 4=>'🥤', 5=>'🍿', 6=>'🍰'];
$catClasses = [1=>'cat-breakfast', 2=>'cat-lunch', 3=>'cat-dinner', 4=>'cat-beverages', 5=>'cat-snacks', 6=>'cat-desserts'];

$foodEmojis = ['Breakfast'=>'🍳','Lunch'=>'🍽️','Dinner'=>'🥩','Beverages'=>'☕','Snacks'=>'🥨','Desserts'=>'🍰'];

include 'includes/header.php';
?>


<?php if (isset($_SESSION['flash'])): ?>
<div id="flashMessage" data-message="<?= htmlspecialchars($_SESSION['flash']['message']) ?>" data-type="<?= $_SESSION['flash']['type'] ?>"></div>
<?php unset($_SESSION['flash']); endif; ?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-bg-pattern"></div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-star"></i>
                #1 Hotel Food Ordering System in Meru
            </div>
            <h1>
                Delicious Food,<br>
                <span>Delivered Fast</span>
            </h1>
            <p><?= t('tagline') ?></p>
            <p style="font-size:15px; color:rgba(255,255,255,0.6);"><?= t('tagline2') ?></p>
            
            <div class="hero-buttons">
                <a href="pages/menu.php" class="btn btn-accent btn-lg">
                    <i class="fas fa-shopping-cart"></i> <?= t('browse_menu') ?>
                </a>
                <?php if (!isLoggedIn()): ?>
                <a href="pages/register.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-user-plus"></i> <?= t('register') ?>
                </a>
                <?php else: ?>
                <a href="pages/track_order.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-map-marker-alt"></i> <?= t('track_order') ?>
                </a>
                <?php endif; ?>
            </div>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-num counter" data-target="500">500</span>
                    <span class="stat-label">Happy Customers</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num counter" data-target="50">50</span>
                    <span class="stat-label">Menu Items</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num">&lt;30</span>
                    <span class="stat-label">Min Delivery</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num">24/7</span>
                    <span class="stat-label">Service</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORIES SECTION -->
<section class="section categories-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag"><?= t('explore_categories') ?></span>
            <h2>What Are You <span style="color:var(--primary)">Craving?</span></h2>
            <div class="section-divider"></div>
        </div>
        
        <div class="categories-grid">
            <?php foreach ($categories as $cat): ?>
            <a href="pages/menu.php?category=<?= $cat['id'] ?>" class="category-card">
                <div class="cat-icon <?= $catClasses[$cat['id']] ?? '' ?>">
                    <?= $catIcons[$cat['id']] ?? '🍽️' ?>
                </div>
                <h3><?= getCategoryName($cat) ?></h3>
                <p><?= $cat['item_count'] ?> items</p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FEATURED ITEMS -->
<section class="section" style="background:var(--bg)">
    <div class="container">
        <div class="section-header">
            <span class="section-tag"><?= t('featured_items') ?></span>
            <h2>Chef's <span style="color:var(--primary)">Recommendations</span></h2>
            <p>Handpicked favorites loved by our guests</p>
            <div class="section-divider"></div>
        </div>
        
        <div class="food-grid">
            <?php foreach ($featuredItems as $item): 
                $emoji = $foodEmojis[$item['cat_name']] ?? '🍽️';
            ?>
            <div class="food-card-wrapper" data-name="<?= strtolower($item['name']) ?>" data-category="<?= $item['category_id'] ?>">
                <div class="food-card">
                    <div class="food-card-img">
                        <?php if (!empty($item['image']) && (str_starts_with($item['image'],'http') || file_exists('assets/images/'.$item['image']))): ?>
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars(getMenuItemName($item)) ?>" loading="lazy" onerror="this.parentElement.innerHTML='<div class=food-placeholder><?= $emoji ?></div>'">
                        <?php else: ?>
                        <div class="food-placeholder"><?= $emoji ?></div>
                        <?php endif; ?>
                        <span class="food-badge featured">⭐ Featured</span>
                        <button class="food-fav" onclick="toggleFav(this, <?= $item['id'] ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="food-card-body">
                        <div class="food-meta">
                            <span class="food-category"><?= getCategoryName(['name'=>$item['cat_name']]) ?></span>
                            <div class="food-rating">
                                <i class="fas fa-star"></i> 4.8
                            </div>
                        </div>
                        <h3><?= getMenuItemName($item) ?></h3>
                        <p class="food-desc"><?= getMenuItemDesc($item) ?></p>
                        <div class="food-info">
                            <span><i class="fas fa-clock"></i> <?= $item['preparation_time'] ?> min</span>
                            <?php if ($item['calories']): ?>
                            <span><i class="fas fa-fire"></i> <?= $item['calories'] ?> <?= t('calories') ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="food-footer">
                            <div class="food-price">
                                <?= CURRENCY ?> <span style="font-family:var(--font-display)"><?= number_format($item['price'], 2) ?></span>
                            </div>
                            <?php if (isLoggedIn()): ?>
                            <button class="btn-add-cart" data-item="<?= $item['id'] ?>" 
                                onclick="addToCart(<?= $item['id'] ?>, '<?= addslashes(getMenuItemName($item)) ?>', <?= $item['price'] ?>, '<?= $emoji ?>')">
                                <i class="fas fa-cart-plus"></i> <?= t('add_to_cart') ?>
                            </button>
                            <?php else: ?>
                            <a href="pages/login.php" class="btn-add-cart">
                                <i class="fas fa-lock"></i> <?= t('login') ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align:center; margin-top:40px;">
            <a href="pages/menu.php" class="btn btn-primary btn-lg">
                <i class="fas fa-th-list"></i> View Full Menu
            </a>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section features-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag"><?= t('why_choose') ?></span>
            <h2>Why Guests <span style="color:var(--primary)">Love Us</span></h2>
            <div class="section-divider"></div>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0)">⚡</div>
                <h3><?= t('fast_delivery') ?></h3>
                <p>We deliver your food to your room or table in under 30 minutes. Track your order in real time from the moment you place it.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe)">👨‍🍳</div>
                <h3><?= t('quality_food') ?></h3>
                <p>All our meals are prepared by certified chefs using the freshest ingredients, ensuring every bite is an exceptional experience.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#fef3c7,#fde68a)">📱</div>
                <h3><?= t('easy_ordering') ?></h3>
                <p>Browse our menu, select your favorites, and place your order in just a few taps. Available in 5 languages for your convenience.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#ede9fe,#ddd6fe)">🗺️</div>
                <h3><?= t('track_realtime') ?></h3>
                <p>Follow your order every step of the way from the kitchen to your door with our live order tracking system.</p>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section" style="background:linear-gradient(135deg, var(--dark), var(--dark2)); color:white;">
    <div class="container">
        <div class="section-header">
            <span class="section-tag" style="color:var(--gold)">Simple Process</span>
            <h2 style="color:white">How It <span style="color:var(--gold)">Works</span></h2>
            <div class="section-divider"></div>
        </div>
        
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:30px; margin-top:20px;">
            <?php
            $steps = [
                ['🔐', '1', 'Register / Login', 'Create your account or log in to access our full menu and start ordering.'],
                ['🍽️', '2', 'Browse Menu', 'Explore our delicious menu categories and find your perfect meal.'],
                ['🛒', '3', 'Add to Cart', 'Add items to your cart, adjust quantities, and add special instructions.'],
                ['💳', '4', 'Checkout & Pay', 'Choose your delivery type and pay via Cash, M-Pesa, or Card.'],
                ['📍', '5', 'Track Order', 'Watch your order status in real time from your dashboard.'],
                ['😋', '6', 'Enjoy Your Meal', 'Receive your food and enjoy the finest hotel dining experience!'],
            ];
            foreach ($steps as $s):
            ?>
            <div style="text-align:center; padding:20px;">
                <div style="font-size:2.5rem; margin-bottom:12px;"><?= $s[0] ?></div>
                <div style="background:var(--primary); color:white; width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; margin:0 auto 12px;"><?= $s[1] ?></div>
                <h4 style="font-weight:700; margin-bottom:8px; color:white;"><?= $s[2] ?></h4>
                <p style="font-size:13px; color:rgba(255,255,255,0.6); line-height:1.7;"><?= $s[3] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="section" style="background:var(--primary-light);">
    <div class="container" style="text-align:center;">
        <h2 style="font-family:var(--font-display); font-size:2.5rem; margin-bottom:16px; color:var(--dark)">
            Ready to Order? 🍽️
        </h2>
        <p style="color:var(--text-light); font-size:18px; max-width:500px; margin:0 auto 30px;">
            Join hundreds of satisfied guests who enjoy our premium hotel dining experience every day.
        </p>
        <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
            <?php if (!isLoggedIn()): ?>
            <a href="pages/register.php" class="btn btn-primary btn-lg">
                <i class="fas fa-user-plus"></i> Get Started Free
            </a>
            <a href="pages/menu.php" class="btn btn-white btn-lg">
                <i class="fas fa-utensils"></i> View Our Menu
            </a>
            <?php else: ?>
            <a href="pages/menu.php" class="btn btn-primary btn-lg">
                <i class="fas fa-utensils"></i> Order Now
            </a>
            <a href="pages/dashboard.php" class="btn btn-white btn-lg">
                <i class="fas fa-tachometer-alt"></i> My Dashboard
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
window.addToCartText = '<?= t("add_to_cart") ?>';
function toggleFav(btn, id) {
    btn.classList.toggle('active');
    btn.querySelector('i').classList.toggle('far');
    btn.querySelector('i').classList.toggle('fas');
}
</script>

<?php include 'includes/footer.php'; ?>
