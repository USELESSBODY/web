<?php
// backend/get_product_by_id.php
header('Content-Type: application/json');

require_once __DIR__ . '/services/ProductService.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo json_encode(['error' => 'Invalid ID']);
    exit();
}

$service = new ProductService();
$product = $service->getById($id);

if ($product) {
    echo json_encode($product->toArray());
} else {
    echo json_encode(['error' => 'Not found']);
}
