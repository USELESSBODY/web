<?php
// backend/get_products.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/services/ProductService.php';

$search   = isset($_GET['search'])   ? trim($_GET['search'])   : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$service  = new ProductService();
$products = $service->getAll($search, $category);

$data = array_map(fn($p) => $p->toArray(), $products);
echo json_encode($data);
