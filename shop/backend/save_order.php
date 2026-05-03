<?php
include "db.php";

$name = $_POST['customer_name'];
$card = $_POST['card_number'];
$product = $_POST['product_name'];
$price = $_POST['price'];

mysqli_query($conn,
"INSERT INTO orders (customer_name, card_number, product_name, price)
VALUES ('$name', '$card', '$product', '$price')");
?>