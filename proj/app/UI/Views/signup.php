<?php
require_once __DIR__ . '/../app/UI/Controllers/AuthController.php';
$controller = new AuthController();
$controller->signup();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - MyApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: #e5e7eb;
        }

        .card {
            background: #1e293b;
            border: none;
            border-radius: 12px;
        }

        .form-control {
            background: #0f172a;
            border: 1px solid #334155;
            color: #e5e7eb;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            background: #0f172a;
            color: #fff;
            border-color: #3b82f6;
            box-shadow: none;
        }

        .btn-success {
            background-color: #22c55e;
            border: none;
        }

        .btn-success:hover {
            background-color: #16a34a;
        }

        a {
            color: #3b82f6;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow p-4 w-100" style="max-width: 400px;">
        
        <h3 class="text-center mb-3">Create Account</h3>

        <form method="POST">
            <input name="username" class="form-control mb-3" placeholder="Username" required>
            <input name="email" type="email" class="form-control mb-3" placeholder="Email" required>
            <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>

            <button class="btn btn-success w-100">Sign Up</button>
        </form>

        <p class="text-center mt-3">
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </div>
</div>

</body>
</html>