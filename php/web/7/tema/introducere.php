<?php
$con = mysqli_connect("localhost", "root", "", "agenda2026");

if (!$con) {
    die("Eroare conexiune: " . mysqli_connect_error());
}

$nume = $_POST['nume_prenume'];
$tel = $_POST['telefon'];
$email = $_POST['email'];
$obs = $_POST['observatii'];

$sql = "INSERT INTO contacte (nume_prenume, telefon, email, observatii)
        VALUES ('$nume', '$tel', '$email', '$obs')";

if (mysqli_query($con, $sql)) {
    echo "Inserare reusita!";
} else {
    echo "Eroare: " . mysqli_error($con);
}

mysqli_close($con);
?>