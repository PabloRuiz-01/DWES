<?php

//Recogida de datos
$num1 = $_POST["num1"];
$num2 = $_POST["num2"];
//2 Validacion de datos
//2.1 Validacion basica
if ($_SERVER['REQUEST_METHOD']) {
    $num1 = $_POST["num1"];
    if (empty($num1)) {
        echo "El campo numero 1 es obligatorio";
    }
}
if ($_SERVER['REQUEST_METHOD']) {
    $num2 = $_POST["num2"];
    if (empty($num2)) {
        echo "El campo numero 1 es obligatorio";
    }
}
//2.2 Validacion con filtros

//2.3 Evitacion de las inyecciones de codigo

$num1 = htmlspecialchars($_POST['num1']);

//3 Procesamiento de datos
function suma($num1, $num2)
{
    return $num1 + $num2;
}
function resta($num1, $num2)
{
    return $num1 - $num2;
}
function multiplicacion($num1, $num2)
{
    return $num1 * $num2;
}
function division($num1, $num2)
{
    if ($num2 != 0) {
        return $num1 / $num2;
    } else {
        return "Error: División por cero";
    }
}
