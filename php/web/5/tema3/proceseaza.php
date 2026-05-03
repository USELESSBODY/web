<?php
$a = $_POST['a'];
$b = $_POST['b'];

$linii = file($a);
$email1 = trim($linii[0]);
$email2 = trim($linii[1]);

$local1 = substr($email1, 0, strpos($email1, '@'));
$local2 = substr($email2, 0, strpos($email2, '@'));

if (strlen($local1) > strlen($local2))
    $rezultat = $email1;
else
    $rezultat = $email2;

file_put_contents($b, $rezultat);

echo $rezultat;
?>
