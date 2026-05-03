<?php
// backend/save_message.php
header('Content-Type: application/json');

require_once __DIR__ . '/services/MessageService.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
    echo json_encode(['error' => 'All fields required']);
    exit();
}

$service = new MessageService();
$ok = $service->save($name, $email, $message);

echo json_encode(['success' => $ok]);
