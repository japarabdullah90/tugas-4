<!-- perulangan while perulangan yang digunakan
untuk mengulang sesuatu yang belum jelas jumlah pengulangan

while (condition){
    statement;
}
==========================
start;
while (condition){
    statement;
    statement;
    increment;
}
 -->

<?php

$i = 1;
while ($i <= 10){
    echo "<p> Sedang Fokus Belajar PHP -$i </p>";
    $i++;
}