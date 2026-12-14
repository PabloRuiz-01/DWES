<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    $coches=["marca"=>"Toyota","modelo"=>"corola"];
    $coches["color"]="Negro Mate";
    $coches+=["año"=> 2026];

    var_dump($coches);
    ?>

</body>

</html>