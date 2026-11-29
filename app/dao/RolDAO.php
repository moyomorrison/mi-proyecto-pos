<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Rol.php';

class RolDAO {
    private $conn;
    public function __construct() { $db = new Database(); $this->conn = $db->getConnection(); }

    public function obtenerTodos() {
        $stmt = $this->conn->prepare("SELECT * FROM roles ORDER BY id ASC");
        $stmt->execute();
        $roles = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) { $roles[] = new Rol($fila); }
        return $roles;
    }
    public function insertar($nombre) {
        $stmt = $this->conn->prepare("INSERT INTO roles (nombre) VALUES (:nombre)");
        return $stmt->execute([':nombre' => $nombre]);
    }
    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM roles WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
?>