<?php

$corecte = 0;

$raspunsuri_corecte = [
1 => 1,
2 => 1,
3 => 1,
4 => 1,
5 => 1,
6 => 1,
7 => 1,
8 => 1,
9 => 1,
10 => 1
];

for($i=1;$i<=10;$i++)
{

echo "Intrebarea ".$i.": ";

if(isset($_POST["q".$i]))
{
$raspuns = $_POST["q".$i];

if($raspuns == $raspunsuri_corecte[$i])
{
echo "CORECT <br>";
$corecte++;
}
else
{
echo "INCORECT. Raspuns corect: ".$raspunsuri_corecte[$i]."<br>";
}

}
else
{
echo "Nu ai raspuns la aceasta intrebare. <br>";
}

}

echo "<br><b>Punctaj obtinut: ".$corecte." / 10</b>";

?>