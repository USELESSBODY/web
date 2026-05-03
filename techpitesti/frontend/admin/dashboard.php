<?php
require_once '../../backend/services/AuthService.php';
require_once '../../backend/services/OrderService.php';
require_once '../../backend/services/ProductService.php';
require_once '../../backend/services/MessageService.php';

$auth = new AuthService();
$auth->requireAdmin('/techpitesti/frontend/admin/login.php');

$orderService   = new OrderService();
$productService = new ProductService();
$msgService     = new MessageService();

$stats    = $orderService->getStats();
$products = $productService->getAll();
$messages = $msgService->getAll();
$orders   = $orderService->getAll();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin TechPitești</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">Tech<span>Pitești</span></div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active">📊 Dashboard</a>
            <a href="products.php">📦 Produse</a>
            <a href="orders.php">🛒 Comenzi</a>
            <a href="messages.php">📨 Mesaje</a>
            <a href="../index.html">🌐 Site public</a>
            <div class="sidebar-logout">
                <a href="../../backend/logout.php">🚪 Deconectare</a>
            </div>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">
        <div class="admin-header">
            <h1>Dashboard</h1>
            <p>Bine ai revenit, <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Comenzi</div>
                <div class="stat-value"><?= $stats['total'] ?? 0 ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Venituri (RON)</div>
                <div class="stat-value"><?= number_format($stats['revenue'] ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Produse</div>
                <div class="stat-value"><?= count($products) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Mesaje noi</div>
                <div class="stat-value"><?= count($messages) ?></div>
            </div>
        </div>

        <!-- RECENT ORDERS -->
        <div class="card" style="margin-bottom:1.5rem">
            <div class="card-header">
                <span class="card-title">Comenzi recente</span>
                <a href="orders.php" class="btn btn-outline btn-sm">Vezi toate</a>
            </div>
            <?php if (empty($orders)): ?>
            <div class="empty-state"><div class="empty-icon">📭</div><p>Nicio comandă.</p></div>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>#</th><th>Client</th><th>Produs</th><th>Preț</th><th>Status</th><th>Data</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($orders, 0, 5) as $o): ?>
                        <tr>
                            <td style="color:var(--text-muted);font-family:'JetBrains Mono',monospace;font-size:.8rem">#<?= $o->id ?></td>
                            <td><?= htmlspecialchars($o->customer_name) ?></td>
                            <td><?= htmlspecialchars($o->product_name) ?></td>
                            <td style="color:var(--accent);font-weight:700"><?= number_format($o->price, 2) ?> RON</td>
                            <td><span class="status status-<?= $o->status ?>"><?= strtoupper($o->status) ?></span></td>
                            <td style="color:var(--text-muted);font-size:.82rem"><?= date('d.m.Y', strtotime($o->order_date)) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

    </main>
</div>
</body>
</html>
