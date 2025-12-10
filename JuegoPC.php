<?php
require_once 'Videojuego.php';

class JuegoPC extends Videojuego {
    private $requisitosSistema;

    public function __construct($id, $titulo, $precio, $requisitosSistema) {
        parent::__construct($id, $titulo, $precio);
        $this->requisitosSistema = $requisitosSistema;
    }

    public function getRequisitosSistema() { return $this->requisitosSistema; }
    public function setRequisitosSistema($req) { $this->requisitosSistema = $req; }

    public function mostrar() {
        parent::mostrar();
        echo "Requisitos: {$this->requisitosSistema}<br>";
    }
}
?>