<?php
$con = mysqli_connect("localhost", "root", "", "agenda2026");

if (!$con) {
    die("Eroare conexiune: " . mysqli_connect_error());
}

$nume = $_POST['nume'];

$sql = "SELECT * FROM contacte WHERE nume_prenume='$nume'";
$rez = mysqli_query($con, $sql);

if (!$rez) {
    die("Eroare la interogare: " . mysqli_error($con));
}

echo "<table border=1>";
echo "<tr><td>Nume</td><td>Telefon</td><td>Email</td><td>Observatii</td></tr>";

while($x = mysqli_fetch_array($rez)){
    echo "<tr>";
    echo "<td>".$x['nume_prenume']."</td>";
    echo "<td>".$x['telefon']."</td>";
    echo "<td>".$x['email']."</td>";
    echo "<td>".$x['observatii']."</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($con);
?>