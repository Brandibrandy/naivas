<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Use POST to clear the cart.']);
    exit;
}

$_SESSION['cart'] = [];
echo json_encode(['success' => true, 'count' => 0]);
