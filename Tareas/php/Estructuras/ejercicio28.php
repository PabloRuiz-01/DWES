<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    $Frutas=["Platano","Manzana","Pera"];

    array_push($Frutas,"Naranja","Mandarina","Limon","Lima");
    array_unshift($Frutas,"Kiwi","Fresas");

    $comidaNoSaludable=array("Pizza","Hamburguesa","Chocolate");

    $comida=array_merge($comidaNoSaludable,$Frutas);
    var_dump($comida);
    array_splice($comida,9,11);    
    var_dump($comida);
    array_pop($comida);
    var_dump($comida);
    array_shift($comida);
    var_dump($comida);

    ?>

</body>

</html>