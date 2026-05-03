<?php
// backend/logout.php
require_once __DIR__ . '/services/AuthService.php';

$auth = new AuthService();
$auth->logout();

header('Location: /techpitesti/frontend/admin/login.php');
exit();
