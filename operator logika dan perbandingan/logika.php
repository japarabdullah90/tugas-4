<?php
//operator logika : operator yang digunakan untuk membandingkan 2 kondisi
//yaitu logika true dan logika fals

//operator and (and atau &&)
//true, jika $a dan $b sama-sama bernilai true 
$hasil = (true and true);
var_dump($hasil); echo "<br>";

//operator and (or atau ||)
//true, jika salah satudari $a atau $b bernilai true 
$hasil = (false and false);
var_dump($hasil); echo "<br>";

//operator and (not atau !)
//true, jika $a bernilai false 
$hasil =true;
var_dump($hasil); echo "<br>";

?>