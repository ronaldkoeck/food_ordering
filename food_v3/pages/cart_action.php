<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart.']);
    exit;
}

$action = $_POST['action'] ?? '';
$itemId = (int)($_POST['item_id'] ?? 0);
$qty = max(1, (int)($_POST['quantity'] ?? 1));

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$conn = getDBConnection();

switch ($action) {
    case 'add':
        $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id=? AND is_available=1");
        $stmt->bind_param("i", $itemId);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        
        if (!$item) {
            echo json_encode(['success' => false, 'message' => 'Item not available.']);
            exit;
        }
        
        if (isset($_SESSION['cart'][$itemId])) {
            $_SESSION['cart'][$itemId]['quantity'] += $qty;
        } else {
            $_SESSION['cart'][$itemId] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $qty,
                'image' => $item['image'],
            ];
        }
        
        $cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));
        echo json_encode(['success' => true, 'message' => 'Item added to cart!', 'cart_count' => $cartCount]);
        break;

    case 'update':
        if (isset($_SESSION['cart'][$itemId])) {
            if ($qty > 0) {
                $_SESSION['cart'][$itemId]['quantity'] = $qty;
            } else {
                unset($_SESSION['cart'][$itemId]);
            }
        }
        
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $cartItem) {
            $subtotal += $cartItem['price'] * $cartItem['quantity'];
        }
        $tax = $subtotal * 0.16;
        $total = $subtotal + $tax;
        $cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));
        
        echo json_encode([
            'success' => true,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'cart_count' => $cartCount
        ]);
        break;

    case 'remove':
        unset($_SESSION['cart'][$itemId]);
        
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $cartItem) {
            $subtotal += $cartItem['price'] * $cartItem['quantity'];
        }
        $tax = $subtotal * 0.16;
        $total = $subtotal + $tax;
        $cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));
        
        echo json_encode([
            'success' => true,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'cart_count' => $cartCount
        ]);
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        echo json_encode(['success' => true, 'cart_count' => 0]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$conn->close();
?>
