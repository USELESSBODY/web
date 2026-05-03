<?php
$a=$_POST['a'];
$b=$_POST['b'];
$c=$_POST['c'];

if($b==$a+1 && $c==$b+1)
 echo "Numere consecutive";
else
 echo "Nu sunt consecutive";
?>