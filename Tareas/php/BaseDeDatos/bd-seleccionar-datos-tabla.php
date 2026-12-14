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

//III.Seleccionar datos tabla
//Clausula WHERE
$sql = "SELECT * FROM tablename WHERE lastname='Gonzalez'";
//Clausula ORDER BY
$sql = "SELECT * FROM tablename WHERE lastname='Gonzalez' ORDER BY lastname";

if ($conn->query($sql) === true) {
    echo "Tabla creada correctamente";
} else {
    echo "Error: no se puede crear la tabla:'(";
}

//IV. Cerrar la conexion

$conn->close();
