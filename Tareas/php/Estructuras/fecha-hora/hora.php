<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hora</title>
</head>
<body>
    <?php
    //Hora (formato 24 horas)
    echo"La hora es ".date("H:i:s")."<br>";
    //Hora (formato 12 horas)
    echo"La hora es ".date("h:i:s a")."<br>";
    
    ?>
</body>
</html>