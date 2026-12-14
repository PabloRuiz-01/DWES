<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha de inicio y de Final</title>
</head>

<body>
    <?php
    //Dias de clase antes de vacaciones de navidad
    $fechaInicio = strtotime("Wednesday");
    $fechaFin = strtotime("+ 5 week", $fechaInicio);
    while ($fechaInicio < $fechaFin) {
        echo date("d M", $fechaInicio) . "<br>";
        $fechaInicio=strtotime("+1 week",$fechaInicio);
    }
    ?>
</body>

</html>