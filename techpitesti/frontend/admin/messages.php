<?php
require_once '../../backend/services/AuthService.php';
require_once '../../backend/services/MessageService.php';

$auth = new AuthService();
$auth->requireAdmin('/techpitesti/frontend/admin/login.php');

$msgService = new MessageService();
$messages = $msgService->getAll();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesaje — Admin TechPitești</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">Tech<span>Pitești</span></div>
        <nav class="sidebar-nav">
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="products.php">📦 Produse</a>
            <a href="orders.php">🛒 Comenzi</a>
            <a href="messages.php" class="active">📨 Mesaje</a>
            <a href="../index.html">🌐 Site public</a>
            <div class="sidebar-logout">
                <a href="../../backend/logout.php">🚪 Deconectare</a>
            </div>
        </nav>
    </aside>

    <main class="admin-main">
        <div class="admin-header">
            <h1>Mesaje Contact</h1>
            <p><?= count($messages) ?> mesaje primite</p>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Toate mesajele</span>
            </div>
            <?php if (empty($messages)): ?>
            <div class="empty-state"><div class="empty-icon">📭</div><p>Niciun mesaj primit.</p></div>
            <?php else: ?>
            <div class="messages-list">
                <?php foreach ($messages as $m): ?>
                <div class="msg-card">
                    <div class="msg-meta">
                        <span>👤 <?= htmlspecialchars($m->name) ?></span>
                        <span>📧 <?= htmlspecialchars($m->email) ?></span>
                        <span>🕐 <?= date('d.m.Y H:i', strtotime($m->created_at)) ?></span>
                    </div>
                    <div class="msg-text"><?= nl2br(htmlspecialchars($m->message)) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
