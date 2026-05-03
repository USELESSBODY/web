<?php
// Conectare la MySQL
$conectare = mysqli_connect("localhost", "root", "", "pw2026");

if (!$conectare) {
    die("Eroare conexiune: " . mysqli_connect_error());
}

// Interogare
$comanda_afisare = "SELECT * FROM orar";
$rez = mysqli_query($conectare, $comanda_afisare);

if (!$rez) {
    die("Eroare la interogare: " . mysqli_error($conectare));
}

// Afisare tabel
echo "Tabelul orar <br><br>";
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

// Inchidere conexiune
mysqli_close($conectare);
?>