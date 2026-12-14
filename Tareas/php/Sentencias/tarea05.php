<?php
//Tipos de datos
//1.Cadena
$a="Hola";
var_dump($a);
echo"<br>";

//2.Entero
$b=8;
var_dump($b);
echo"<br>";

//3.Float
$c=9.75;
var_dump($c);
echo"<br>";

//4.Boolean
$d=true;
var_dump($d);
echo"<br>";

//5.Array
$semana=["Lunes","Martes","Miercoles","Jueves","Viernes","Sabado","Domingo"];
var_dump($semana);
echo"<br>";

//6.Objetos
class coche{
    public $modelo;
    public $color;
    public function __construct($modelo,$color) {
        $this->modelo=$modelo;
        $this->color=$color;
    }
}
var_dump($e);
echo"<br>";

//Recurso
$f=null;
var_dump($f);
echo"<br>";

//Null
$g=null;
var_dump($g);
echo"<br>";



?>