<?php
/*Una cookie es un pequeño fragmento de texto 
que el servidor envia a al navegador y este las almacena.

El navegador envia la cookie, de nuevo, al servidor, con cada solicitud HTTP.

Por ese motivo se puede recuperar informacion posteriormente.

Las cookies son ideales para almacenar la informacion que se puede recuperar posteriormente:
-Nombre de usuario
-Estado de inicio de sesion
-Contenido del carrito de compra
-Preferencias de idioma
-Seguimiento de la actividad del usuario
*/

/*1.Crear Cookie */
/*
    funcion setcookie()
    setcoolie(name, value, expire, path, domain, secure, httponly)
    Parametros:
    -name(Obligatorio):Nombre de la Cookie
    -value(opcional):Valor de la cookie
    -expire(opcional):Caducidad de la cookie
    -path(opcional):Ruta del servidor donde se encuentra la cookie 
    -domain(opcional):Dominio de la cookie
    -secure(opcional):La cookie solamente se puede transmitir a traves de una conexion HTTPS(segura)
    -httponly(opcional):Si esta true indica que solo se puede acceder a ella a traves de HTTP

Nota:
A la "funcion setcookie()" hay que llamrla antes de que se envie cualquier resultado, ya que las cookies 
forman parte del encabexado HTTP.
 */

/*2.Recuperar "cookie"*/
/*
La variable superglobal $_COOKIE    
nos permite recuperar el valor de una cookie 
*/

$cookieName = "username";
$cookieValue = "Pepe";

/*1.Crear cookie */

setcookie($cookieName, $cookieValue);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cokkies</title>
</head>

<body>
    <?php

    if (isset($_COOKIE[$cookieName])) {
        echo "Cookie: " . $cookieName . " en el cliente<br>";
        echo "Valor: " . htmlspecialchars($_COOKIE[$cookieName]);
    }else{
        echo "Cookie: " . $cookieName . " no esta en el cliente<br>";
    }

    ?>
</body>

</html>