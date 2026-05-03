<?php
// backend/get_categories.php
header('Content-Type: application/json');

require_once __DIR__ . '/services/ProductService.php';

$service = new ProductService();
echo json_encode($service->getCategories());
