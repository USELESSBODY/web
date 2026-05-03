<?php
include "db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

if ($search != "") {
    $query = "SELECT * FROM products 
              WHERE name LIKE '%$search%' 
              OR description LIKE '%$search%'";
} else {
    $query = "SELECT * FROM products";
}

$result = mysqli_query($conn, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>