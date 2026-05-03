<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit();
}

include "../../backend/db.php";

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
</head>
<body>

<h1>Products Admin</h1>

<a href="dashboard.php">Dashboard</a> |
<a href="add_product.php">Add Product</a> |
<a href="../../backend/logout.php">Logout</a>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="product">
        <h3><?php echo $row['name']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <b><?php echo $row['price']; ?> RON</b><br><br>

        <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="../../backend/delete_product.php?id=<?php echo $row['id']; ?>">Delete</a>
    </div>
<?php } ?>

</body>
</html>