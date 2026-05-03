<?php
include "db.php";

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];

mysqli_query($conn,
"INSERT INTO products (name, description, price)
VALUES ('$name', '$description', '$price')");

header("Location: ../frontend/admin/products.php");
?>