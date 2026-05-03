<?php
$a = $_POST['a'];
$b = $_POST['b'];

$linii = file($a);
$n = trim($linii[0]);

$s = "";
$contor = 0;

for ($i = 1; $i <= $n; $i++) {
    $tel = trim($linii[$i]);
    if (substr($tel, 0, 3) == '+40') {
        $contor++;
        $s = $s . $tel . "\n";
    }
}

$rezultat = $contor . "\n" . $s;
file_put_contents($b, $rezultat);

echo $contor . "<br>";
echo nl2br($s);
?>
