<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Categoria.php';

class CategoriaDAO {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function obtenerTodas() {
        $query = "SELECT * FROM categorias ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $categorias = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categorias[] = new Categoria($fila);
        }
        return $categorias;
    }

    public function insertar($nombre) {
        $query = "INSERT INTO categorias (nombre) VALUES (:nombre)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $query = "DELETE FROM categorias WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>