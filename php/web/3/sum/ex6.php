<?php
$a=$_POST['a'];
$b=$_POST['b'];

for($i=$a;$i<=$b;$i++)
{
 if($i%2!=0)
  echo $i." ";
}
?>