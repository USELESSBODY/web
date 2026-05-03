<?php
$a = $_POST['a'];
$b = $_POST['b'];

$linii = file($a);
$n = $linii[0];
$x = array();
$linii[1] = $linii[1] . " ";

for ($i = 1; $i <= $n; $i++) {
    $p = strpos($linii[1], " ");
    $x[$i] = substr($linii[1], 0, $p);
    $linii[1] = substr($linii[1], $p + 1);
}

$s = "";
for ($i = 1; $i <= $n; $i++)
    if ($x[$i] >= 10 && $x[$i] <= 99)
        $s = $s . $x[$i] . " ";

file_put_contents($b, $s);

echo $s;
?>
