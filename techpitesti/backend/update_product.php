<?php
// backend/update_product.php
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/ProductService.php';

$auth = new AuthService();
$auth->requireAdmin('/techpitesti/frontend/admin/login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int)($_POST['id'] ?? 0);
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $category    = trim($_POST['category'] ?? 'General');

    $service = new ProductService();
    $service->update($id, $name, $description, $price, $category);
}

header('Location: /techpitesti/frontend/admin/products.php');
exit();
