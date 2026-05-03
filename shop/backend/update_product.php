<?php
include "db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];

mysqli_query($conn,
"UPDATE products SET
name='$name',
description='$description',
price='$price'
WHERE id=$id");

header("Location: ../frontend/admin/products.php");
?>