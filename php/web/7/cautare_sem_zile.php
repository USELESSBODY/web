<?php
// Conectare
$conectare = mysqli_connect("localhost", "root", "", "pw2026");

if (!$conectare) {
    die("Eroare conexiune: " . mysqli_connect_error());
}

// Verificare input
if (!isset($_POST['semestru']) || empty($_POST['semestru'])) {
    die("Nu a fost introdus semestrul!");
}

$semestru = $_POST['semestru'];

// Prepared statement
$stmt = mysqli_prepare($conectare, 
    "SELECT semestru, zi, interval_orar FROM orar WHERE semestru = ?"
);

mysqli_stmt_bind_param($stmt, "s", $semestru);
mysqli_stmt_execute($stmt);

$rez = mysqli_stmt_get_result($stmt);

// Afisare
echo "Tabelul informatiilor cautate <br><br>";
echo "<table border='1'>";
echo "<tr>
<td>semestru</td>
<td>zi</td>
<td>interval_orar</td>
</tr>";

while ($x = mysqli_fetch_assoc($rez)) {
    echo "<tr>";
    echo "<td>" . $x['semestru'] . "</td>";
    echo "<td>" . $x['zi'] . "</td>";
    echo "<td>" . $x['interval_orar'] . "</td>";
    echo "</tr>";
}

echo "</table>";

// Inchidere
mysqli_stmt_close($stmt);
mysqli_close($conectare);
?>