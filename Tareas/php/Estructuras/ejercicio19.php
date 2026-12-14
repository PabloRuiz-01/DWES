<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    $finde = ["Viernes", "Domingo"];

    $finde[0]="Sabado";

    var_dump($finde);
    foreach ($finde as $dia) {
        echo"$dia <br>";
    }

    ?>

</body>

</html>