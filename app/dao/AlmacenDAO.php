<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Almacen.php';

class AlmacenDAO {
    private $conn;
    public function __construct() { $db = new Database(); $this->conn = $db->getConnection(); }

    public function obtenerTodos() {
        $stmt = $this->conn->prepare("SELECT * FROM almacenes ORDER BY id ASC");
        $stmt->execute();
        $almacenes = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) { $almacenes[] = new Almacen($fila); }
        return $almacenes;
    }
    public function insertar($datos) {
        $stmt = $this->conn->prepare("INSERT INTO almacenes (nombre, ubicacion) VALUES (:nombre, :ubicacion)");
        return $stmt->execute([':nombre' => $datos['nombre'], ':ubicacion' => $datos['ubicacion']]);
    }
}
?>