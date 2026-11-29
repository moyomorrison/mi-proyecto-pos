<?php
class Usuario {
    private $id;
    private $nombre;
    private $email;
    private $password;
    private $rol;
    private $empresa_id;

    public function __construct($datos = []) {
        $this->id = $datos['id'] ?? null;
        $this->nombre = $datos['nombre'] ?? '';
        $this->email = $datos['email'] ?? '';
        $this->password = $datos['password'] ?? '';
        $this->rol = $datos['rol'] ?? 'Cajero';
        $this->empresa_id = $datos['empresa_id'] ?? 1;
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getRol() { return $this->rol; }
    public function getEmpresaId() { return $this->empresa_id; }
}
?>