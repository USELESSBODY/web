<?php
require_once '../app/UI/Controllers/AuthController.php';
$controller = new AuthController();
$controller->signup();
?>

<form method="POST">
    <input name="username" placeholder="Username"><br>
    <input name="email" placeholder="Email"><br>
    <input name="password" type="password"><br>
    <button>Sign Up</button>
</form>