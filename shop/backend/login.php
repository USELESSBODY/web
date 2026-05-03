<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$result = mysqli_query($conn,
"SELECT * FROM admin WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($result) == 1) {
    $_SESSION['admin'] = $username;
    header("Location: ../frontend/admin/orders.html");
} else {
    echo "Invalid login";
}
?>