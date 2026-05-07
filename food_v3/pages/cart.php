<?php
$pageTitle = 'Cart';
require_once '../includes/config.php';

if (!isLoggedIn()) {
    redirect(SITE_URL . '/pages/login.php');
}

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    if (empty($_SESSION['cart'])) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Your cart is empty!'];
        redirect(SITE_URL . '/pages/cart.php');
    }
    
    $conn = getDBConnection();
    
    $deliveryType = sanitize($_POST['delivery_type'] ?? 'room_service');
    $deliveryLocation = sanitize($_POST['delivery_location'] ?? '');
    $paymentMethod = sanitize($_POST['payment_method'] ?? 'cash');
    $specialInstructions = sanitize($_POST['special_instructions'] ?? '');
    
    // Calculate totals
    $subtotal = 0;
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $tax = $subtotal * 0.16;
    $total = $subtotal + $tax;
    
    $orderNumber = generateOrderNumber();
    $userId = $_SESSION['user_id'];
    
    // Insert order
    $siEsc = $conn->escape_string($specialInstructions);
    $dlEsc = $conn->escape_string($deliveryLocation);
    $conn->query("INSERT INTO orders (user_id, order_number, total_amount, delivery_type, delivery_location, payment_method, special_instructions) VALUES ('$userId', '$orderNumber', '$total', '$deliveryType', '$dlEsc', '$paymentMethod', '$siEsc')");
    $orderId = $conn->insert_id;
    
    if ($orderId) {
        // Insert order items
        foreach ($_SESSION['cart'] as $item) {
            $itemId = $item['id'];
            $qty = $item['quantity'];
            $price = $item['price'];
            $sub = $price * $qty;
            $conn->query("INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, subtotal) VALUES ('$orderId', '$itemId', '$qty', '$price', '$sub')");
        }
        
        // Insert payment record
        $conn->query("INSERT INTO payments (order_id, amount, payment_method, status) VALUES ('$orderId', '$total', '$paymentMethod', 'pending')");
        
        // Create notification for user
        $msg = $conn->escape_string("Your order $orderNumber has been placed successfully! We will notify you when it is confirmed.");
        $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ('$userId', 'Order Placed Successfully', '$msg', 'order')");
        
        // Notify admin
        $adminResult = $conn->query("SELECT id FROM users WHERE role='admin' LIMIT 1");
        if ($adminRow = $adminResult->fetch_assoc()) {
            $adminId = $adminRow['id'];
            $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ('$adminId', 'New Order Received', 'New order $orderNumber requires approval.', 'order')");
        }
        
        $_SESSION['cart'] = [];
        $conn->close();
        
        // If mpesa, redirect to payment page
        if ($paymentMethod === 'mpesa') {
            redirect(SITE_URL . '/pages/payment.php?order=' . $orderNumber . '&amount=' . $total);
        }
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => t('order_success') . ' Order #' . $orderNumber];
        redirect(SITE_URL . '/pages/track_order.php?order=' . $orderNumber);
    }
    $conn->close();
}

// Get cart items with details
$cartItems = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    $conn = getDBConnection();
    foreach ($_SESSION['cart'] as $itemId => $cartItem) {
        $result = $conn->query("SELECT m.*, c.name as cat_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id WHERE m.id = $itemId");
        if ($row = $result->fetch_assoc()) {
            $row['quantity'] = $cartItem['quantity'];
            $row['subtotal'] = $row['price'] * $row['quantity'];
            $cartItems[] = $row;
            $subtotal += $row['subtotal'];
        }
    }
    $conn->close();
}

$tax = $subtotal * 0.16;
$total = $subtotal + $tax;
$deliveryFee = 0; // Free delivery

$foodEmojis = ['Breakfast'=>'🍳','Lunch'=>'🍽️','Dinner'=>'🥩','Beverages'=>'☕','Snacks'=>'🥨','Desserts'=>'🍰'];

include '../includes/header.php';
?>


<div class="page-hero">
    <div class="container">
        <h1><?= t('your_cart') ?></h1>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>/index.php"><?= t('home') ?></a>
            <span class="sep">/</span>
            <span><?= t('cart') ?></span>
        </div>
    </div>
</div>

<section class="section cart-section">
    <div class="container">
        <?php if (empty($cartItems)): ?>
        <div class="empty-state">
            <div class="empty-icon">🛒</div>
            <h3><?= t('empty_cart') ?></h3>
            <p>Looks like you haven't added anything yet. Browse our menu and find something delicious!</p>
            <a href="menu.php" class="btn btn-primary btn-lg">
                <i class="fas fa-utensils"></i> Browse Menu
            </a>
        </div>
        <?php else: ?>
        
        <form method="POST">
        <div class="cart-layout">
            <!-- Cart Items -->
            <div>
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fas fa-shopping-cart"></i> Your Order (<?= count($cartItems) ?> items)</h3>
                        <button type="button" onclick="if(confirm('Clear cart?')) { fetch('<?= SITE_URL ?>/pages/cart_action.php', {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'action=clear'}).then(()=>location.reload()); }" class="btn btn-sm" style="background:#fee2e2; color:#991b1b; border:none;">
                            <i class="fas fa-trash"></i> Clear Cart
                        </button>
                    </div>
                    <div id="cartItemsContainer">
                        <div class="cart-table-header">
                            <span>Item</span>
                            <span>Price</span>
                            <span>Quantity</span>
                            <span>Subtotal</span>
                            <span></span>
                        </div>
                        <?php foreach ($cartItems as $item): 
                            $emoji = $foodEmojis[$item['cat_name']] ?? '🍽️';
                        ?>
                        <div class="cart-item" data-cart-item="<?= $item['id'] ?>">
                            <div class="cart-item-info">
                                <div class="cart-item-img">
                                    <?php if (!empty($item['image']) && file_exists('../assets/images/' . $item['image'])): ?>
                                    <img src="<?= SITE_URL ?>/assets/images/<?= $item['image'] ?>" alt="">
                                    <?php else: ?>
                                    <span style="font-size:1.8rem;"><?= $emoji ?></span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="cart-item-name"><?= getMenuItemName($item) ?></div>
                                    <div class="cart-item-cat"><?= getCategoryName(['name'=>$item['cat_name']]) ?></div>
                                </div>
                            </div>
                            <div style="font-weight:600; color:var(--primary);">
                                <?= CURRENCY ?> <?= number_format($item['price'], 2) ?>
                            </div>
                            <div class="qty-control">
                                <button type="button" class="qty-btn" data-action="minus">−</button>
                                <input type="number" class="qty-input" value="<?= $item['quantity'] ?>" min="1" max="20" data-item-id="<?= $item['id'] ?>">
                                <button type="button" class="qty-btn" data-action="plus">+</button>
                            </div>
                            <div style="font-weight:700;">
                                <?= CURRENCY ?> <span class="item-subtotal"><?= number_format($item['subtotal'], 2) ?></span>
                            </div>
                            <button type="button" class="remove-btn" data-item-id="<?= $item['id'] ?>" title="Remove">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Special Instructions -->
                <div class="table-card" style="margin-top:20px; padding:24px;">
                    <h4 style="margin-bottom:16px; font-family:var(--font-display);">
                        <i class="fas fa-comment-alt" style="color:var(--primary);"></i> <?= t('special_instructions') ?>
                    </h4>
                    <textarea name="special_instructions" class="form-control" placeholder="Any special requests? Allergies? Dietary requirements?" rows="3"></textarea>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="cart-summary">
                <h3>Order Summary</h3>
                
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="cartSubtotal"><?= CURRENCY ?> <?= number_format($subtotal, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>VAT (16%)</span>
                    <span id="cartTax"><?= CURRENCY ?> <?= number_format($tax, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>Delivery Fee</span>
                    <span style="color:var(--primary);">Free</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="cartTotal"><?= CURRENCY ?> <?= number_format($total, 2) ?></span>
                </div>

                <!-- Delivery Type -->
                <div class="delivery-options" style="margin-top:20px;">
                    <h4><?= t('delivery_type') ?></h4>
                    <label class="radio-option selected">
                        <input type="radio" name="delivery_type" value="room_service" checked>
                        <span>🛏️</span>
                        <label><?= t('room_service') ?></label>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="delivery_type" value="table">
                        <span>🪑</span>
                        <label><?= t('table_service') ?></label>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="delivery_type" value="takeaway">
                        <span>🥡</span>
                        <label><?= t('takeaway') ?></label>
                    </label>
                </div>

                <!-- Delivery Location -->
                <div class="form-group" id="locationField">
                    <label class="form-label">Room/Table Number</label>
                    <div class="input-group">
                        <i class="fas fa-map-marker-alt input-icon"></i>
                        <input type="text" name="delivery_location" class="form-control" placeholder="e.g., Room 204 or Table 5" value="<?= isset($_SESSION['user_room']) ? $_SESSION['user_room'] : '' ?>">
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="form-group">
                    <label class="form-label"><?= t('payment_method') ?></label>
                    <select name="payment_method" class="form-control">
                        <option value="cash">💵 <?= t('cash') ?></option>
                        <option value="mpesa">📱 <?= t('mpesa') ?></option>
                        <option value="card">💳 <?= t('card') ?></option>
                        <option value="room_charge">🏨 <?= t('room_charge') ?></option>
                    </select>
                </div>

                <button type="submit" name="place_order" class="btn btn-primary w-100 btn-lg" style="justify-content:center; margin-top:10px;">
                    <i class="fas fa-check-circle"></i> <?= t('place_order') ?>
                </button>

                <a href="menu.php" class="btn w-100" style="justify-content:center; margin-top:12px; background:var(--bg); color:var(--text); border:2px solid var(--border);">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
                
                <div style="display:flex; gap:8px; justify-content:center; margin-top:16px; font-size:12px; color:var(--text-light);">
                    <span>🔒 Secure checkout</span>
                    <span>•</span>
                    <span>📱 M-Pesa accepted</span>
                </div>
            </div>
        </div>
        </form>
        <?php endif; ?>
    </div>
</section>

<script>
// Update subtotals on qty change
document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('change', function() {
        const row = this.closest('.cart-item');
        const price = parseFloat(row.querySelector('.cart-item-info').nextElementSibling.textContent.replace(/[^0-9.]/g,''));
        const qty = parseInt(this.value) || 1;
        row.querySelector('.item-subtotal').textContent = (price * qty).toFixed(2);
        
        // Update cart via AJAX
        fetch('<?= SITE_URL ?>/pages/cart_action.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'action=update&item_id=' + this.dataset.itemId + '&quantity=' + qty
        }).then(r => r.json()).then(d => {
            if (d.success) {
                document.getElementById('cartSubtotal').textContent = 'KSh ' + parseFloat(d.subtotal).toFixed(2);
                document.getElementById('cartTax').textContent = 'KSh ' + parseFloat(d.tax).toFixed(2);
                document.getElementById('cartTotal').textContent = 'KSh ' + parseFloat(d.total).toFixed(2);
            }
        });
    });
});

// Delivery type toggle
document.querySelectorAll('.radio-option').forEach(opt => {
    opt.addEventListener('click', function() {
        document.querySelectorAll('.radio-option').forEach(o => o.classList.remove('selected'));
        this.classList.add('selected');
        const input = this.querySelector('input[type="radio"]');
        if (input) input.checked = true;
    });
});
</script>

<?php include '../includes/footer.php'; ?>