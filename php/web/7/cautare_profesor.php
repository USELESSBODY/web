<?php
// Conectare
$conectare = mysqli_connect("localhost", "root", "");

if (!$conectare) {
    die("Eroare conexiune: " . mysqli_connect_error());
}

// Creare baza de date daca nu exista
mysqli_query($conectare, "CREATE DATABASE IF NOT EXISTS pw2026");

// Selectare baza de date
mysqli_select_db($conectare, "pw2026");

// Creare tabel daca nu exista
$creare_tabel = "CREATE TABLE IF NOT EXISTS orar (
    semestru VARCHAR(40),
    zi VARCHAR(40),
    interval_orar VARCHAR(40),
    an_studiu VARCHAR(40),
    grupa_studiu VARCHAR(40),
    denumire_curs VARCHAR(40),
    tip_curs VARCHAR(40),
    profesor VARCHAR(40)
)";
mysqli_query($conectare, $creare_tabel);

// Verificare input
if (
    !isset($_POST['semestru'], $_POST['zi'], $_POST['interval_orar'],
            $_POST['an_studiu'], $_POST['grupa_studiu'],
            $_POST['denumire_curs'], $_POST['tip_curs'], $_POST['profesor'])
) {
    die("Date incomplete!");
}

// Preluare date
$semestru = $_POST['semestru'];
$zi = $_POST['zi'];
$interval_orar = $_POST['interval_orar'];
$an_studiu = $_POST['an_studiu'];
$grupa_studiu = $_POST['grupa_studiu'];
$denumire_curs = $_POST['denumire_curs'];
$tip_curs = $_POST['tip_curs'];
$profesor = $_POST['profesor'];

// Prepared statement (INSERT sigur)
$stmt = mysqli_prepare($conectare,
    "INSERT INTO orar (semestru, zi, interval_orar, an_studiu, grupa_studiu, denumire_curs, tip_curs, profesor)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "ssssssss",
    $semestru, $zi, $interval_orar, $an_studiu,
    $grupa_studiu, $denumire_curs, $tip_curs, $profesor
);

$rez = mysqli_stmt_execute($stmt);

if (!$rez) {
    echo "Eroare la introducerea datelor";
} else {
    echo "Introducere cu succes in tabelul orar";
}

// Inchidere
mysqli_stmt_close($stmt);
mysqli_close($conectare);
?>