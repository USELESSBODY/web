<?php
// backend/login.php
require_once __DIR__ . '/services/AuthService.php';

$auth = new AuthService();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($auth->login($username, $password)) {
        header('Location: /techpitesti/frontend/admin/dashboard.php');
        exit();
    } else {
        header('Location: /techpitesti/frontend/admin/login.php?error=1');
        exit();
    }
}

header('Location: /techpitesti/frontend/admin/login.php');
exit();
