<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Use POST to add items to the cart.']);
    exit;
}

$productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
if (!$productId || $productId < 1) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please choose a valid product.']);
    exit;
}

$product = $pdo->prepare('SELECT id FROM products WHERE id = ?');
$product->execute([$productId]);
if (!$product->fetch()) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'This product is no longer available.']);
    exit;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$_SESSION['cart'][$productId] = (int) ($_SESSION['cart'][$productId] ?? 0) + 1;
$count = array_sum(array_map('intval', $_SESSION['cart']));
echo json_encode(['success' => true, 'count' => $count]);
