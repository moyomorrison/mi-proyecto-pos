<?php
class Rol {
    private $id, $nombre;
    public function __construct($datos = []) {
        $this->id = $datos['id'] ?? null;
        $this->nombre = $datos['nombre'] ?? '';
    }
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
}
?>