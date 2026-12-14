<?php
//Creacion de la clase persona
class persona
{
    //Atributos de la clase persona
    public string $nombre;
    public string $apellidos;
    public string $genero;
    public string $nacionalidad;
    public string $fechaNacimiento;
    public string $fechaEmision;
    public string $fechaValidez;
    public string $numeroSoporte;

    //Constructor de la clase persona
    public function __construct($nombre, $apellidos, $genero, $nacionalidad, $fechaNacimiento, $fechaEmision, $fechaValidez, $numeroSoporte)
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->genero = $genero;
        $this->nacionalidad = $nacionalidad;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->fechaEmision = $fechaEmision;
        $this->fechaValidez = $fechaValidez;
        $this->numeroSoporte = $numeroSoporte;
    }

    //Seters de la clase persona
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function setApellidos($apellidos)
    {
        $this->apellidos = $apellidos;
    }
    public function setGenero($genero)
    {
        $this->genero = $genero;
    }
    public function setNacionalidad($nacionalidad)
    {
        $this->nacionalidad = $nacionalidad;
    }
    public function setFechaNacimiento($fechaNacimiento)
    {
        $this->fechaNacimiento = $fechaNacimiento;
    }
    public function setFechaEmision($fechaEmision)
    {
        $this->fechaEmision = $fechaEmision;
    }
    public function setFechaValidez($fechaValidez)
    {
        $this->fechaValidez = $fechaValidez;
    }
    public function setNumeroSoporte($numeroSoporte)
    {
        $this->numeroSoporte = $numeroSoporte;
    }

    //Geters de la clase persona
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getApellidos()
    {
        return $this->apellidos;
    }
    public function getGenero()
    {
        return $this->genero;
    }
    public function getNacionalidad()
    {
        return $this->nacionalidad;
    }
    public function getFechaNacimiento()
    {
        return $this->fechaNacimiento;
    }
    public function getFechaEmision()
    {
        return $this->fechaEmision;
    }
    public function getFechaValidez()
    {
        return $this->nombre;
    }
    public function getNumeroSoporte()
    {
        return $this->numeroSoporte;
    }

    //Destructor de la clase persona
    public function __destruct()
    {
        echo "Conexión cerrada: {$this->nombre}<br>";
    }
}

//Creacion de la clase estudiante a partir de la clase perosna
class estudiante extends persona
{
    //Atributos unicamente de la clase estudiante
    public string $modulo;

    //Constructor de la clase estudiante
    public function __construct($nombre, $apellidos, $genero, $nacionalidad, $fechaNacimiento, $fechaEmision, $fechaValidez, $numeroSoporte, $modulo)
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->genero = $genero;
        $this->nacionalidad = $nacionalidad;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->fechaEmision = $fechaEmision;
        $this->fechaValidez = $fechaValidez;
        $this->numeroSoporte = $numeroSoporte;
        $this->modulo = $modulo;
    }

    //Seters de la clase estudiante
    public function setModulo($modulo)
    {
        $this->modulo = $modulo;
    }

    //Geters de la clase estudiante
    public function getModulo()
    {
        return $this->modulo;
    }

    //Destructor de la clase estudiante
    public function __destruct()
    {
        echo "Conexión cerrada: {$this->nombre}<br>";
    }
}

//Creacion de la clase docente apartir de la clase persona
class docente extends persona
{

    //Atributo unicamente de la clase docente
    public string $modulo;

    //Constructor de la clase docente
    public function __construct($nombre, $apellidos, $genero, $nacionalidad, $fechaNacimiento, $fechaEmision, $fechaValidez, $numeroSoporte, $modulo)
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->genero = $genero;
        $this->nacionalidad = $nacionalidad;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->fechaEmision = $fechaEmision;
        $this->fechaValidez = $fechaValidez;
        $this->numeroSoporte = $numeroSoporte;
        $this->modulo = $modulo;
    }

    //Seters de la clase docente
    public function setModulo($modulo)
    {
        $this->modulo = $modulo;
    }

    //Geters de la clase docente
    public function getModulo()
    {
        return $this->modulo;
    }

    //Destructor de la clase docente
    public function __destruct()
    {
        echo "Conexión cerrada: {$this->nombre}<br>";
    }
}

//Creacion de un objeto de la clase persona(si da error es por la version de php me dijo la profesora)
$persona1 = new persona();

//Asignacion de valor a los atributos de la clase mediante los setters
$persona1->setNombre("Carmen");
$persona1->setApellidos("Española Española");
$persona1->setGenero("F");
$persona1->setNacionalidad("ESP");
$persona1->setFechaNacimiento("01-01-1980");
$persona1->setFechaEmision("02-06-2021");
$persona1->setFechaValidez("02-06-2031");
$persona1->setNumeroSoporte("CAA000000");

//Creacion de un objeto de la clase estudiante(si da error es por la version de php me dijo la profesora)
$estudiante1 = new estudiante();

//Asignacion de valor a los atributos de la clase mediante los setters
$estudiante1->setNombre("Carmen");
$estudiante1->setApellidos("Española Española");
$estudiante1->setGenero("F");
$estudiante1->setNacionalidad("ESP");
$estudiante1->setFechaNacimiento("01-01-1980");
$estudiante1->setFechaEmision("02-06-2021");
$estudiante1->setFechaValidez("02-06-2031");
$estudiante1->setNumeroSoporte("CAA000000");
$estudiante1->setModulo("DAW");

//Creacion de un objeto de la clase docente(si da error es por la version de php me dijo la profesora)
$docente1 = new docente();

//Asignacion de valor a los atributos de la clase mediante los setters
$docente1->setNombre("Carmen");
$docente1->setApellidos("Española Española");
$docente1->setGenero("F");
$docente1->setNacionalidad("ESP");
$docente1->setFechaNacimiento("01-01-1980");
$docente1->setFechaEmision("02-06-2021");
$docente1->setFechaValidez("02-06-2031");
$docente1->setNumeroSoporte("CAA000000");
$docente1->setModulo("DAW");
