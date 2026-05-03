<?php
require_once '../../backend/services/AuthService.php';
require_once '../../backend/services/ProductService.php';

$auth = new AuthService();
$auth->requireAdmin('/techpitesti/frontend/admin/login.php');

$productService = new ProductService();
$products = $productService->getAll();
$categories = ['Gaming', 'Tastaturi', 'Audio', 'Stocare', 'Monitoare', 'Periferice', 'Componente', 'Accesorii', 'General'];
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produse — Admin TechPitești</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">Tech<span>Pitești</span></div>
        <nav class="sidebar-nav">
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="products.php" class="active">📦 Produse</a>
            <a href="orders.php">🛒 Comenzi</a>
            <a href="messages.php">📨 Mesaje</a>
            <a href="../index.html">🌐 Site public</a>
            <div class="sidebar-logout">
                <a href="../../backend/logout.php">🚪 Deconectare</a>
            </div>
        </nav>
    </aside>

    <main class="admin-main">
        <div class="admin-header">
            <h1>Gestionare Produse</h1>
            <p><?= count($products) ?> produse în baza de date</p>
        </div>

        <!-- ADD PRODUCT FORM -->
        <div class="card" style="margin-bottom:1.5rem">
            <div class="card-header">
                <span class="card-title">Adaugă produs nou</span>
            </div>
            <form method="POST" action="../../backend/add_product.php">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nume produs</label>
                        <input name="name" class="form-input" placeholder="ex: Gaming Mouse XYZ" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Preț (RON)</label>
                        <input name="price" type="number" step="0.01" min="0" class="form-input" placeholder="199.99" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Descriere</label>
                    <input name="description" class="form-input" placeholder="Descriere scurtă a produsului..." required>
                </div>
                <div class="form-group">
                    <label class="form-label">Categorie</label>
                    <select name="category" class="form-select">
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c ?>"><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">+ Adaugă produs</button>
            </form>
        </div>

        <!-- PRODUCTS TABLE -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Lista produselor</span>
            </div>
            <?php if (empty($products)): ?>
            <div class="empty-state"><div class="empty-icon">📭</div><p>Niciun produs.</p></div>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>#</th><th>Nume</th><th>Categorie</th><th>Preț</th><th>Acțiuni</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <td style="color:var(--text-muted);font-family:'JetBrains Mono',monospace;font-size:.8rem"><?= $p->id ?></td>
                            <td>
                                <div style="font-weight:600"><?= htmlspecialchars($p->name) ?></div>
                                <div style="font-size:.8rem;color:var(--text-muted)"><?= htmlspecialchars(substr($p->description, 0, 60)) ?>...</div>
                            </td>
                            <td><span class="badge"><?= htmlspecialchars($p->category) ?></span></td>
                            <td style="color:var(--accent);font-weight:700;font-family:'Syne',sans-serif"><?= number_format($p->price, 2) ?> RON</td>
                            <td>
                                <div class="action-btns">
                                    <button class="btn btn-outline btn-sm"
                                        onclick="openEdit(<?= $p->id ?>,'<?= htmlspecialchars(addslashes($p->name)) ?>','<?= htmlspecialchars(addslashes($p->description)) ?>',<?= $p->price ?>,'<?= $p->category ?>')">
                                        ✏ Editează
                                    </button>
                                    <a href="../../backend/delete_product.php?id=<?= $p->id ?>"
                                       class="btn btn-danger"
                                       onclick="return confirm('Ștergi produsul \'<?= htmlspecialchars(addslashes($p->name)) ?>\'?')">
                                        🗑 Șterge
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">Editează produs</span>
            <button class="modal-close" onclick="closeEdit()">✕</button>
        </div>
        <form method="POST" action="../../backend/update_product.php">
            <input type="hidden" name="id" id="editId">
            <div class="form-group">
                <label class="form-label">Nume</label>
                <input name="name" id="editName" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Descriere</label>
                <input name="description" id="editDesc" class="form-input" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Preț (RON)</label>
                    <input name="price" id="editPrice" type="number" step="0.01" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Categorie</label>
                    <select name="category" id="editCat" class="form-select">
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c ?>"><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
                ✓ Salvează modificările
            </button>
        </form>
    </div>
</div>

<script>
function openEdit(id, name, desc, price, cat) {
    document.getElementById('editId').value    = id;
    document.getElementById('editName').value  = name;
    document.getElementById('editDesc').value  = desc;
    document.getElementById('editPrice').value = price;
    document.getElementById('editCat').value   = cat;
    document.getElementById('editModal').classList.add('open');
}
function closeEdit() {
    document.getElementById('editModal').classList.remove('open');
}
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEdit();
});
</script>
</body>
</html>
