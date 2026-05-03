<?php
// Conectare
$conectare = mysqli_connect("localhost", "root", "", "pw2026");

if (!$conectare) {
    die("Eroare conexiune: " . mysqli_connect_error());
}

// Verificare input
if (!isset($_POST['semestru']) || !isset($_POST['zi']) ||
    empty($_POST['semestru']) || empty($_POST['zi'])) {
    die("Date incomplete!");
}

$semestru = $_POST['semestru'];
$zi = $_POST['zi'];

// Prepared statement
$stmt = mysqli_prepare($conectare, 
    "SELECT * FROM orar WHERE semestru = ? AND zi = ?"
);

mysqli_stmt_bind_param($stmt, "ss", $semestru, $zi);
mysqli_stmt_execute($stmt);

$rez = mysqli_stmt_get_result($stmt);

// Afisare
echo "Tabelul informatiilor cautate <br><br>";
echo "<table border='1'>";
echo "<tr>
<td>semestru</td>
<td>zi</td>
<td>interval_orar</td>
<td>an_studiu</td>
<td>grupa_studiu</td>
<td>denumire_curs</td>
<td>tip_curs</td>
<td>profesor</td>
</tr>";

while ($x = mysqli_fetch_assoc($rez)) {
    echo "<tr>";
    echo "<td>" . $x['semestru'] . "</td>";
    echo "<td>" . $x['zi'] . "</td>";
    echo "<td>" . $x['interval_orar'] . "</td>";
    echo "<td>" . $x['an_studiu'] . "</td>";
    echo "<td>" . $x['grupa_studiu'] . "</td>";
    echo "<td>" . $x['denumire_curs'] . "</td>";
    echo "<td>" . $x['tip_curs'] . "</td>";
    echo "<td>" . $x['profesor'] . "</td>";
    echo "</tr>";
}

echo "</table>";

// Inchidere
mysqli_stmt_close($stmt);
mysqli_close($conectare);
?>