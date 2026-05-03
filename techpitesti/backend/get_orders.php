<?php
// backend/get_orders.php
header('Content-Type: application/json');

require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/OrderService.php';

$auth = new AuthService();
if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$service = new OrderService();
$orders  = $service->getAll();
$data    = array_map(fn($o) => $o->toArray(), $orders);
echo json_encode($data);
