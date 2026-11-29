<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Cliente.php';

class ClienteDAO {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function obtenerTodos() {
        $query = "SELECT * FROM clientes ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $clientes = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $clientes[] = new Cliente($fila);
        }
        return $clientes;
    }

    public function insertar($datos) {
        $query = "INSERT INTO clientes (nombre, telefono, email, direccion) VALUES (:nombre, :telefono, :email, :direccion)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nombre' => $datos['nombre'], 
            ':telefono' => $datos['telefono'], 
            ':email' => $datos['email'], 
            ':direccion' => $datos['direccion']
        ]);
    }

    public function eliminar($id) {
        $query = "DELETE FROM clientes WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    public function registrarPago($id, $monto) {
        $query = "UPDATE clientes SET saldo = saldo - :monto WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':monto' => $monto, ':id' => $id]);
    }
}
?>