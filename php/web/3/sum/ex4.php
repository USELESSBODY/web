<?php
$n=$_POST['n'];
$s=0;

for($i=2;$i<=$n;$i=$i+2)
{
 $s=$s+$i;
}

echo "Suma este ".$s;
?>