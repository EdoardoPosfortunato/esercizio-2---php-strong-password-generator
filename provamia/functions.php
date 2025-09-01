<?php

$password = '';

if (isset($_POST["numcar"])) {

$_SESSION["numerocaratteri"] = $_POST["numcar"];
$_SESSION["numeri"] = isset($_POST["number"]);
$_SESSION["lettere"] = isset($_POST["letter"]);
$_SESSION["simboli"] = isset($_POST["symbol"]);

}



function generatePSW($lunghezza) {
    // tutti i caratteri che vuoi includere
    $chars = "";

    if ($_SESSION["numeri"]) {
    
    $chars .= "0123456789";
    }
    
    if ($_SESSION["lettere"]) {
    
    $chars .= "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    }

    if ($_SESSION["simboli"]) {

        $chars .= "!@#$%^&*()_-+=<>?";
    }


    // 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-+=<>?'

    $max = strlen($chars) - 1;

    for ($i = 0; $i < $lunghezza; $i++) {
        $password .= $chars[random_int(0, $max)]; // random_int più sicuro di rand
    }

    return $password;
}



?>