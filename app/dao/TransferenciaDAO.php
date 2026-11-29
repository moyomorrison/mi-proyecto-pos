<?php
require_once __DIR__ . '/../../config/database.php';

class TransferenciaDAO {
    private $conn;
    public function __construct() { $db = new Database(); $this->conn = $db->getConnection(); }

    // Registrar la transferencia
    public function registrar($datos) {
        // Validar que el origen y destino no sean iguales
        if ($datos['origen'] === $datos['destino']) return false;

        try {
            $this->conn->beginTransaction();

            // 1. Validar stock global antes de transferir
            $stmtStock = $this->conn->prepare("SELECT existencia FROM productos WHERE id = :id");
            $stmtStock->execute([':id' => $datos['producto_id']]);
            $prod = $stmtStock->fetch(PDO::FETCH_ASSOC);

            if (!$prod || $prod['existencia'] < $datos['cantidad']) {
                return false; // No hay stock suficiente
            }

            // 2. Registrar la transferencia en el historial
            $query = "INSERT INTO transferencias (producto_id, almacen_origen_id, almacen_destino_id, cantidad) 
                      VALUES (:producto, :origen, :destino, :cantidad)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':producto' => $datos['producto_id'],
                ':origen' => $datos['origen'],
                ':destino' => $datos['destino'],
                ':cantidad' => $datos['cantidad']
            ]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // Obtener el historial
    public function obtenerHistorial() {
        $query = "SELECT t.*, p.nombre AS producto, a1.nombre AS origen, a2.nombre AS destino 
                  FROM transferencias t
                  INNER JOIN productos p ON t.producto_id = p.id
                  INNER JOIN almacenes a1 ON t.almacen_origen_id = a1.id
                  INNER JOIN almacenes a2 ON t.almacen_destino_id = a2.id
                  ORDER BY t.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>