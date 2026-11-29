<?php
class Proveedor {
    private $id; private $nombre; private $telefono; private $email; private $direccion;
    public function __construct($datos = []) {
        $this->id = $datos['id'] ?? null; $this->nombre = $datos['nombre'] ?? '';
        $this->telefono = $datos['telefono'] ?? ''; $this->email = $datos['email'] ?? ''; $this->direccion = $datos['direccion'] ?? '';
    }
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getTelefono() { return $this->telefono; }
    public function getEmail() { return $this->email; }
    public function getDireccion() { return $this->direccion; }
}
?>