<?php


// $nama = array("ajo", "umar", "abdullah", "ayu", "aisyah",);
// for ($i = 0; $i < 5; $i++){
//     echo "$nama[$i] <br>";
// }

// $nama = array("ajo", "umar", "abdullah", "ayu", "aisyah",);
// foreach($nama as $value){
//     echo "$value <br>";
// }

$nama = array(
    1 => "abdullah",
    22 => "aisyah",
    34 => "ajo",
    47 => "umar",
    58 => "ayu",
);
foreach ($nama as $key => $value){
    echo "Urutan ke $key adalah $value <br>";
}

?>