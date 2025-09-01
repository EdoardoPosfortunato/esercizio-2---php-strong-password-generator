<?php

require './functions.php';

session_start();

if (isset($_POST["numcar"])) {

$_SESSION["numerocaratteri"] = $_POST["numcar"];
$_SESSION["numeri"] = isset($_POST["number"]);
$_SESSION["lettere"] = isset($_POST["letter"]);
$_SESSION["simboli"] = isset($_POST["symbol"]);

}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Password PHP</h1>


    <?php

//    var_dump($_SESSION);

    $numerocaratteri = $_SESSION["numerocaratteri"];

    echo 'La password di ' . $numerocaratteri . ' caratteri creata è: ' . generatePSW($numerocaratteri);


    echo '<br><a href="./index.php">Torna al generatore</a>';


    ?>

</body>

</html>