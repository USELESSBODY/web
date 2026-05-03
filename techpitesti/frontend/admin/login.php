<?php
require_once '../../backend/services/AuthService.php';
$auth = new AuthService();
if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — TechPitești</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="login-page">
    <div class="login-card fade-in">
        <div class="login-logo">
            <h1>Tech<span style="color:var(--accent)">Pitești</span></h1>
            <p>Panou de administrare</p>
        </div>
        <?php if ($error): ?>
        <div class="error-msg">✗ Utilizator sau parolă incorecte.</div>
        <?php endif; ?>
        <form method="POST" action="../../backend/login.php">
            <div class="form-group">
                <label class="form-label">Utilizator</label>
                <input name="username" class="form-input" placeholder="admin" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Parolă</label>
                <input name="password" type="password" class="form-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:.5rem">
                → Intră în panou
            </button>
        </form>
        <p style="text-align:center;margin-top:1.25rem;font-size:.8rem;color:var(--text-muted)">
            <strong>Demo:</strong> admin / admin123
        </p>
    </div>
</div>
</body>
</html>
