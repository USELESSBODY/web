<?php
// backend/delete_product.php
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/ProductService.php';

$auth = new AuthService();
$auth->requireAdmin('/techpitesti/frontend/admin/login.php');

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $service = new ProductService();
    $service->delete($id);
}

header('Location: /techpitesti/frontend/admin/products.php');
exit();
