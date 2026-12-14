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

//II.Crear conexion con mysqli
//Programacion orientada a objetos
$conn = new mysqli($serverName, $userName, $password);

//Comprobar la conexion
if ($conn->connect_error) {
    die("Conexion fallida" . $conn->connect_error);
}
echo "Conexion establecida correctamente:)";

//III. Crear la base de datos

$sql = "CREATE DATABASE dbname";
if ($conn->query($sql) === true) {
    echo "Base de datos creada correctamente";
} else {
    echo "Error: no se puede crear la base de datos:'(";
}

//IV. Cerrar la conexion

$conn->close();