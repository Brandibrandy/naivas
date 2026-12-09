<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json');

$cart = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
$productQuery = $pdo->prepare('SELECT id, name, price, image_url, stock_quantity FROM products WHERE id = ?');
$items = [];
$count = 0;
$subtotal = 0;

foreach ($cart as $productId => $quantity) {
    $productId = filter_var($productId, FILTER_VALIDATE_INT);
    $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
    if (!$productId || $productId < 1 || !$quantity || $quantity < 1) {
        unset($_SESSION['cart'][$productId]);
        continue;
    }

    $productQuery->execute([$productId]);
    $product = $productQuery->fetch();
    if (!$product) {
        unset($_SESSION['cart'][$productId]);
        continue;
    }

    $lineTotal = (float) $product['price'] * $quantity;
    $items[] = [
        'id' => (int) $product['id'],
        'name' => $product['name'],
        'price' => (float) $product['price'],
        'image_url' => $product['image_url'],
        'stock_quantity' => $product['stock_quantity'] === null ? null : (int) $product['stock_quantity'],
        'quantity' => $quantity,
        'line_total' => $lineTotal,
    ];
    $count += $quantity;
    $subtotal += $lineTotal;
}

echo json_encode([
    'success' => true,
    'items' => $items,
    'count' => $count,
    'subtotal' => $subtotal,
]);