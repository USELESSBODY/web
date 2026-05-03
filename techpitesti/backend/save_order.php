<?php
// backend/save_order.php
header('Content-Type: application/json');

require_once __DIR__ . '/services/OrderService.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

$name       = trim($_POST['customer_name'] ?? '');
$email      = trim($_POST['customer_email'] ?? '');
$productName = trim($_POST['product_name'] ?? '');
$productId  = (int)($_POST['product_id'] ?? 0);
$price      = (float)($_POST['price'] ?? 0);

if (!$name || !$email || !$productName || $price <= 0) {
    echo json_encode(['error' => 'Missing required fields']);
    exit();
}

$service = new OrderService();
$orderId = $service->place($name, $email, $productName, $productId, $price);

if ($orderId > 0) {
    echo json_encode(['success' => true, 'order_id' => $orderId]);
} else {
    echo json_encode(['error' => 'Failed to save order']);
}
