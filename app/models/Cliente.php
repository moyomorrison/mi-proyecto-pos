<?php
class Cliente {
    private $id;
    private $nombre;
    private $telefono;
    private $email;
    private $direccion;
    private $saldo;

    public function __construct($datos = []) {
        $this->id = $datos['id'] ?? null;
        $this->nombre = $datos['nombre'] ?? '';
        $this->telefono = $datos['telefono'] ?? '';
        $this->email = $datos['email'] ?? '';
        $this->direccion = $datos['direccion'] ?? '';
        $this->saldo = $datos['saldo'] ?? 0.00;
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getTelefono() { return $this->telefono; }
    public function getEmail() { return $this->email; }
    public function getDireccion() { return $this->direccion; }
    public function getSaldo() { return $this->saldo; }
}
?>