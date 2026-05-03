<?php
$a=$_POST['a'];
$b=$_POST['b'];

$p=1;

for($i=1;$i<=$b;$i++)
{
 $p=$p*$a;
}

echo "Rezultat = ".$p;
?>