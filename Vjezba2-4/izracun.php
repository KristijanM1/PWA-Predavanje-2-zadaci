<?php


/*
ZADATAK
Izračunajte kolika je varijabla c, ako se varijabla a i b mijenjaju.
Korisnik mora upisati podatke za vrijednost a i za vrijednost b
.
Formula:
c = (3a–b) / 2
*/



$vA = $_GET['a'] ?? 0;
$vB = $_GET['b'] ?? 0;
$rezultat = (3*$vA - $vB) / 2;

echo "a = $vA";
echo "<br>";
echo "b = $vB";
echo "<br>";


echo "c = (3 * $vA - $vB) / 2 = $rezultat"

?>