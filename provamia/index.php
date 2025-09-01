<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Crea la tua PSW</h1>

    <form action="./results.php" method="POST">

        <label for="numcar">Quanti caratteri deve avere la tua PSW</label>
        <input type="number" id="numcar" min="5" max="21" name="numcar">
        <br>
        <label for="number">Vuoi includere i numeri</label>
        <input type="checkbox" name="number" id="number">
        <br>
        <label for="letter">Vuoi includere le lettere</label>
        <input type="checkbox" name="letter" id="letter">
        <br>
        <label for="symbol">Vuoi includere caratteri speciali</label>
        <input type="checkbox" name="symbol" id="symbol">
        <br>
        <br>

        <button type="submit">Crea PSW</button>
    </form>
    <hr>



</body>

</html>