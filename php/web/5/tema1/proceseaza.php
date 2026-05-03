<?php
$a = $_POST['a'];
$b = $_POST['b'];

$continut = file_get_contents($a);
$cuvant = trim($continut);

$s = "";
for ($i = 0; $i < strlen($cuvant); $i++) {
    $s = $s . $cuvant[$i] . "\n";
}

file_put_contents($b, $s);

echo $s;
?>
