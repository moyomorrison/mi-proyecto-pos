<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Proveedor.php';

class ProveedorDAO {
    private $conn;
    public function __construct() { $db = new Database(); $this->conn = $db->getConnection(); }

    public function obtenerTodos() {
        $stmt = $this->conn->prepare("SELECT * FROM proveedores ORDER BY id DESC");
        $stmt->execute();
        $provs = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) { $provs[] = new Proveedor($fila); }
        return $provs;
    }
    public function insertar($datos) {
        $stmt = $this->conn->prepare("INSERT INTO proveedores (nombre, telefono, email, direccion) VALUES (:nombre, :telefono, :email, :direccion)");
        return $stmt->execute([':nombre' => $datos['nombre'], ':telefono' => $datos['telefono'], ':email' => $datos['email'], ':direccion' => $datos['direccion']]);
    }
    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM proveedores WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
?>