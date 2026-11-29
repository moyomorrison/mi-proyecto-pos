<?php
require_once __DIR__ . '/../../config/database.php';

class EmpresaDAO {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function obtenerDatos() {
        $stmt = $this->conn->prepare("SELECT * FROM empresas WHERE id = 1");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

        public function actualizar($datos) {
        $stmt = $this->conn->prepare("UPDATE empresas SET nombre=:nombre, eslogan=:eslogan, rfc=:rfc, telefono=:telefono, correo=:correo, direccion=:direccion WHERE id = 1");
        return $stmt->execute([
            ':nombre' => $datos['nombre'], 
            ':eslogan' => $datos['eslogan'], 
            ':rfc' => $datos['rfc'], // <-- Cambiado
            ':telefono' => $datos['telefono'], 
            ':correo' => $datos['correo'], 
            ':direccion' => $datos['direccion']
        ]);
    }
}
?>