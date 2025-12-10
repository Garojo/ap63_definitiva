<?php

class GestorVideojuegos {
    private $videojuegos = [];

    public function crear($videojuego) {
        $this->videojuegos[] = $videojuego;
    }

    public function listar() {
        return $this->videojuegos;
    }

    public function buscarPorId($id) {
        foreach ($this->videojuegos as $juego) {
            if ($juego->getId() == $id) {
                return $juego;
            }
        }
        return null;
    }

    public function actualizar($id, $titulo, $precio) {
        $juego = $this->buscarPorId($id);
        if ($juego) {
            $juego->setTitulo($titulo);
            $juego->setPrecio($precio);
            return true;
        }
        return false;
    }

    public function eliminar($id) {
        foreach ($this->videojuegos as $key => $juego) {
            if ($juego->getId() == $id) {
                unset($this->videojuegos[$key]);
                $this->videojuegos = array_values($this->videojuegos); // Reindexar
                return true;
            }
        }
        return false;
    }
}
?>