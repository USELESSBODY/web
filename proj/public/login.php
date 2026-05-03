<?php
require_once '../app/UI/Controllers/AuthController.php';
$controller = new AuthController();
$controller->login();
?>

<form method="POST">
    <input name="email" placeholder="Email"><br>
    <input name="password" type="password"><br>
    <button>Login</button>
</form>