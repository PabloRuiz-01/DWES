<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    $a = 7;

    switch ($a) {
        case $a <= 4:
            echo "Suspenso";
            break;

        case $a = 5:
            echo "Suficiente";
            break;

        case $a = 6:
            echo "Bien";
            break;

        case $a = 7 || $a = 8:
            echo "Notable";
            break;

        case $a = 9 || $a = 10:
            echo "Sobresaliente";
            break;

        default:
            echo "Nota no valida";
            break;
    }

    ?>

</body>

</html>