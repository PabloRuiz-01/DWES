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

    $resultado=match($a){

        "0"=>"Suspenso",
        "1"=>"Suspenso",
        "2"=>"Suspenso",
        "3"=>"Suspenso",
        "4"=>"Suspenso",
        "5"=>"Aprobado",
        "6"=>"Bien",
        "7"=>"Notable",
        "8"=>"Notable alto",
        "9"=>"Sobresaliente",
        "10"=>"Sobresaliente alto"
    };

    echo $resultado;

    ?>

</body>

</html>