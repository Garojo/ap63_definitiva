<?php
class Videojuego {
    private $id;
    private $titulo;
    private $precio;

    public function __construct($id, $titulo, $precio) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->precio = $precio;
    }

    public function getId() { return $this->id; }
    public function getTitulo() { return $this->titulo; }
    public function getPrecio() { return $this->precio; }

    public function setId($id) { $this->id = $id; }
    public function setTitulo($titulo) { $this->titulo = $titulo; }
    public function setPrecio($precio) { $this->precio = $precio; }

    public function mostrar() {
        echo "[{$this->id}] {$this->titulo} - {$this->precio} €<br>";
    }
}
?>