<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../../backend/db.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h1>Edit Product</h1>

<form method="POST" action="../../backend/update_product.php">
    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

    <input name="name" value="<?php echo $product['name']; ?>"><br><br>
    <input name="description" value="<?php echo $product['description']; ?>"><br><br>
    <input name="price" value="<?php echo $product['price']; ?>"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>