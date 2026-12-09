<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Use POST to update the cart.']);
    exit;
}

$productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';
if (!$productId || $productId < 1 || !in_array($action, ['increase', 'decrease', 'remove'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'The cart update is invalid.']);
    exit;
}

if (!isset($_SESSION['cart'][$productId])) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'This item is not in your cart.']);
    exit;
}

if ($action === 'increase') {
    require_once __DIR__ . '/../includes/db_connect.php';
    $productQuery = $pdo->prepare('SELECT stock_quantity FROM products WHERE id = ?');
    $productQuery->execute([$productId]);
    $product = $productQuery->fetch();
    if (!$product) {
        unset($_SESSION['cart'][$productId]);
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'This product is no longer available.']);
        exit;
    }

    if ($product['stock_quantity'] !== null && (int) $_SESSION['cart'][$productId] >= (int) $product['stock_quantity']) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'No more stock is available for this product.']);
        exit;
    }
}

if ($action === 'remove' || ($action === 'decrease' && $_SESSION['cart'][$productId] <= 1)) {
    unset($_SESSION['cart'][$productId]);
} elseif ($action === 'increase') {
    $_SESSION['cart'][$productId]++;
} else {
    $_SESSION['cart'][$productId]--;
}

$count = array_sum(array_map('intval', $_SESSION['cart']));
echo json_encode(['success' => true, 'count' => $count]);