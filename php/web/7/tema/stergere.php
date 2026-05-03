<?php
$con = mysqli_connect("localhost", "root", "", "agenda2026");

if (!$con) {
    die("Eroare conexiune: " . mysqli_connect_error());
}

$nume = $_POST['nume'];

$sql = "DELETE FROM contacte WHERE nume_prenume='$nume'";

if (mysqli_query($con, $sql)) {
    echo "Stergere realizata!";
} else {
    echo "Eroare: " . mysqli_error($con);
}

mysqli_close($con);
?>