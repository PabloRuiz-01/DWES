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

        0,1,2,3,4=>"Suspenso",
        5=>"Aprobado",
        6=>"Bien",
        7,8=>"Notable",
        9,10=>"Sobresaliente",
        
    };

    echo $resultado;

    ?>

</body>

</html>