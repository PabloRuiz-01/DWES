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

//II.Crear y cerrar la conexion
//1.mysqli
$conn = new mysqli($serverName, $userName, $password, $dbname);
//1.1.Comprobar la conexion
if ($conn->connect_error) {
    die("Conexion fallida" . $conn->connect_error);
}
echo "Conexion establecida correctamente:)";

//1.2. Cerrar la conexion
//a) Programación Estructurada/Modular
mysqli_close($conn);
//b) Programación orientada a Objetos
$conn -> close();

//2.PDO
try {
    $conn = new PDO("mysql:host=$serverName;dbname=$dbname", $userName, $password);
    //2.1.Comprobar la conexion
    //a)Versiones anteriores a 8.0
    // $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);
    echo "Conexion establecida correctamente:)";
    //a)Versiones posteriores a 8.0
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexion establecida correctamente:)";
} catch (PDOException $e) {
    echo "Conexion " . $e->getMessage();
}
$conn = null;