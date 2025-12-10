<?php
require_once 'Videojuego.php';

class JuegoConsola extends Videojuego {
    private $plataforma;

    public function __construct($id, $titulo, $precio, $plataforma) {
        parent::__construct($id, $titulo, $precio);
        $this->plataforma = $plataforma;
    }

    public function getPlataforma() { return $this->plataforma; }
    public function setPlataforma($plataforma) { $this->plataforma = $plataforma; }

    public function mostrar() {
        parent::mostrar();
        echo "Plataforma: {$this->plataforma}<br>";
    }
}
?>