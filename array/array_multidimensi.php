<?php

// Array multidimensi
$kelas = [
    ["nama" => "ajo", "umur" => 20],
    ["nama" => "umar", "umur" => 22],
    ["nama" => "ayu", "umur" => 19]
];
echo "Array Multidimensi:<br>";
foreach ($kelas as $siswa) {
    echo "Nama: " . $siswa["nama"] . ", Umur: " . $siswa["umur"] . "<br>";
}

?>