<?php

$n = $_POST['n'];
$s = 0;

for($i=1;$i<=$n;$i++)
{
    $s = $s + $i;
}

echo "Suma este ".$s;

?>