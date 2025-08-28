<!--
if (kondisi){
    statement;
}
-->
<?php

    $user = "ajo";

    if($user == "admin"){
        echo "selamat datang admin";
    }

    if($user == "ajo"):
        echo "selamat datang ajo";
    endif

?>