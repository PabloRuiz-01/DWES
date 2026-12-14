<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha-Hora</title>
</head>

<body>
    <?php
    echo date_default_timezone_get();
    echo "<br>";

    //Fecha y Hora (Madrid)
    date_default_timezone_set("Europe/Madrid");
    echo "La fecha y hora actual son " . date("d-m-Y H:i:s") . "<br>";

    //Fecha y Hora (Canarias)
    date_default_timezone_set("Atlantic/Canary");
    echo "La fecha y hora actual son " . date("d-m-Y H:i:s") . "<br>";

    //Tiempo Unix (desde el 1 de enero de 1970 a las 0:00 horas GMT)
    //GMT :Greenwich Mean Time(Hora del meridiano de Greenwich)
    //Devuelve el timeStamp(en segundos)
    //mktime(hour, time, seconds, month, day, year)
    $dia = mktime(0, 0, 0, 11, 16, 2026);

    echo "Hay " . date("l" . $dia) . " segundos (unix) desde el 1 de enero de 1970";
    echo "<br>";

    //time()
    //Esta funcion devuelve la hora actual como una marca de tiempo Unix
    echo "Ahora son: " . time();
    echo "<br>";

    //Formato del timestamp
    $t = time();
    $tiempoActual = date('d-m-Y H:i:s', $t);
    echo $tiempoActual;
    echo "<br>";

    ?>
</body>

</html>