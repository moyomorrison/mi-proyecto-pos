<?php
class Almacen {
    private $id, $nombre, $ubicacion;
    public function __construct($datos = []) {
        $this->id = $datos['id'] ?? null;
        $this->nombre = $datos['nombre'] ?? '';
        $this->ubicacion = $datos['ubicacion'] ?? '';
    }
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getUbicacion() { return $this->ubicacion; }
}
?>