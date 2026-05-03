<?php
require_once '../../backend/services/AuthService.php';
require_once '../../backend/services/OrderService.php';

$auth = new AuthService();
$auth->requireAdmin('/techpitesti/frontend/admin/login.php');

$orderService = new OrderService();
$orders = $orderService->getAll();
$stats  = $orderService->getStats();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comenzi — Admin TechPitești</title>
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
            <a href="orders.php" class="active">🛒 Comenzi</a>
            <a href="messages.php">📨 Mesaje</a>
            <a href="../index.html">🌐 Site public</a>
            <div class="sidebar-logout">
                <a href="../../backend/logout.php">🚪 Deconectare</a>
            </div>
        </nav>
    </aside>

    <main class="admin-main">
        <div class="admin-header">
            <h1>Comenzi</h1>
            <p><?= $stats['total'] ?? 0 ?> comenzi · <?= number_format($stats['revenue'] ?? 0, 2) ?> RON total venituri</p>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Toate comenzile</span>
            </div>
            <?php if (empty($orders)): ?>
            <div class="empty-state"><div class="empty-icon">📭</div><p>Nicio comandă plasată încă.</p></div>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>#</th><th>Client</th><th>Email</th><th>Produs</th><th>Preț</th><th>Status</th><th>Data</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td style="color:var(--text-muted);font-family:'JetBrains Mono',monospace;font-size:.8rem">#<?= $o->id ?></td>
                            <td style="font-weight:600"><?= htmlspecialchars($o->customer_name) ?></td>
                            <td style="color:var(--text-secondary);font-size:.85rem"><?= htmlspecialchars($o->customer_email) ?></td>
                            <td><?= htmlspecialchars($o->product_name) ?></td>
                            <td style="color:var(--accent);font-weight:700"><?= number_format($o->price, 2) ?> RON</td>
                            <td><span class="status status-<?= $o->status ?>"><?= strtoupper($o->status) ?></span></td>
                            <td style="color:var(--text-muted);font-size:.82rem"><?= date('d.m.Y H:i', strtotime($o->order_date)) ?></td>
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
