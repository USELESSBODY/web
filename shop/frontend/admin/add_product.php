<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h1>Add Product</h1>

<form method="POST" action="../../backend/add_product.php">
    <input name="name" placeholder="Name" required><br><br>
    <input name="description" placeholder="Description" required><br><br>
    <input name="price" placeholder="Price" required><br><br>
    <button type="submit">Add</button>
</form>

</body>
</html>