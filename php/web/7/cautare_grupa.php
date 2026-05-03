<?php
// Conectare
$conectare = mysqli_connect("localhost", "root", "", "pw2026");

if (!$conectare) {
    die("Eroare conexiune: " . mysqli_connect_error());
}

// Verificare input
if (!isset($_POST['grupa_studiu'])) {
    die("Nu a fost trimisa grupa!");
}

$grupa_studiu = $_POST['grupa_studiu'];

// Prepared statement
$stmt = mysqli_prepare($conectare, 
    "SELECT grupa_studiu, interval_orar FROM orar WHERE grupa_studiu = ?"
);

mysqli_stmt_bind_param($stmt, "s", $grupa_studiu);
mysqli_stmt_execute($stmt);

$rez = mysqli_stmt_get_result($stmt);

// Afisare
echo "Tabelul informatiilor cautate <br><br>";
echo "<table border='1'>";
echo "<tr><td>grupa_studiu</td><td>interval_orar</td></tr>";

while ($x = mysqli_fetch_assoc($rez)) {
    echo "<tr>";
    echo "<td>" . $x['grupa_studiu'] . "</td>";
    echo "<td>" . $x['interval_orar'] . "</td>";
    echo "</tr>";
}

echo "</table>";

// Inchidere
mysqli_stmt_close($stmt);
mysqli_close($conectare);
?>