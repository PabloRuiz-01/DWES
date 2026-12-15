<?php

class libro
{
    public string $titulo;
    public string $autor;
    public int $paginas;
    public string $genero;
    public string $ISBN;
    public float $precio;

    function __construct(string $titulo, string $autor, int $paginas, string $genero, string $ISBN, float $precio)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->paginas = $paginas;
        $this->genero = $genero;
        $this->ISBN = $ISBN;
        $this->precio = $precio;
    }

    function setTitulo(string $titulo)
    {
        $this->titulo = $titulo;
    }
    function setAutor(string $autor)
    {
        $this->autor = $autor;
    }
    function setPaginas(int $paginas)
    {
        $this->paginas = $paginas;
    }
    function setGenero(string $genero)
    {
        $this->genero = $genero;
    }
    function setISBN(string $ISBN)
    {
        $this->ISBN = $ISBN;
    }
    function setPrecio(float $precio)
    {
        $this->precio = $precio;
    }

    function getTitulo()
    {
        return $this->titulo;
    }
    function getAutor()
    {
        return $this->autor;
    }
    function getPaginas()
    {
        return $this->paginas;
    }
    function getGenero()
    {
        return $this->genero;
    }
    function getISBN()
    {
        return $this->ISBN;
    }
    function getPrecio()
    {
        return $this->precio;
    }

    function pintarTitulo(){
        echo $this->titulo;
    }
    function pintarAutor(){
        echo $this->autor;
    }
    function pintarPrecio(){
        echo $this->precio;
    }

    public function __destruct()
    {
        echo "Libro eliminado: {$this->titulo}<br>";
    }
}
