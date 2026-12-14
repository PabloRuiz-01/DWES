<?php
//--------------------------
//Conexion a la base de datos
//--------------------------
//I.Datos para realizar la conexion
//1.Servidor
$serverName = "localHost";
//2.Usuario
$userName = "username";
//3.Clave
$password = "password";
//4.Base de datos
$dbname = "mydb";

//II.Crear conexion con mysqli
//Programacion orientada a objetos
$conn = new mysqli($serverName, $userName, $password);

//Comprobar la conexion
if ($conn->connect_error) {
    die("Conexion fallida" . $conn->connect_error);
}
echo "Conexion establecida correctamente:)";

//III.Actualizar datos tabla

$sql = "UPDATE tablename set email='nuevo@email' WHERE id='1'";

if ($conn->query($sql) === true) {
    echo "Tabla creada correctamente";
} else {
    echo "Error: no se puede crear la tabla:'(";
}

//IV. Cerrar la conexion

$conn->close();
