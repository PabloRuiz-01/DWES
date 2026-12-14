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

//III. Crear la base de datos

$sql = "CREATE TABLE tablename(
id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
firstname VARCHAR(30) NOT NULL,
lastname VARCHAR(30) NOT NULL,
email NOT NULL,
)";
if ($conn->query($sql) === true) {
    echo "Tabla creada correctamente";
} else {
    echo "Error: no se puede crear la tabla:'(";
}

//IV. Cerrar la conexion

$conn->close();
