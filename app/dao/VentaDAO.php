<?php
require_once __DIR__ . '/../../config/database.php';

class VentaDAO {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Agregamos $tipo_pago a la función
    public function registrarVenta($usuario_id, $cliente_id, $total, $carrito, $tipo_pago) {
        try {
            // 1. Iniciamos la transacción
            $this->conn->beginTransaction();

            // 2. Insertamos la cabecera de la venta con cliente_id y tipo_pago
            $queryVenta = "INSERT INTO ventas (usuario_id, cliente_id, total, tipo_pago) VALUES (:usuario_id, :cliente_id, :total, :tipo_pago)";
            $stmtVenta = $this->conn->prepare($queryVenta);
            $stmtVenta->bindParam(':usuario_id', $usuario_id);
            $stmtVenta->bindParam(':cliente_id', $cliente_id);
            $stmtVenta->bindParam(':total', $total);
            $stmtVenta->bindParam(':tipo_pago', $tipo_pago);
            $stmtVenta->execute();
            
            // Obtenemos el ID de la venta que se acaba de crear
            $venta_id = $this->conn->lastInsertId();

            // 3. Recorremos el carrito para guardar el detalle y actualizar el stock
            foreach ($carrito as $item) {
                // Guardar en detalle_ventas
                $subtotal = $item['precio'] * $item['cantidad'];
                $queryDetalle = "INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario, subtotal) 
                                 VALUES (:venta_id, :producto_id, :cantidad, :precio, :subtotal)";
                $stmtDetalle = $this->conn->prepare($queryDetalle);
                $stmtDetalle->bindParam(':venta_id', $venta_id);
                $stmtDetalle->bindParam(':producto_id', $item['id']);
                $stmtDetalle->bindParam(':cantidad', $item['cantidad']);
                $stmtDetalle->bindParam(':precio', $item['precio']);
                $stmtDetalle->bindParam(':subtotal', $subtotal);
                $stmtDetalle->execute();

                // Restar el stock del producto
                $queryStock = "UPDATE productos SET existencia = existencia - :cantidad WHERE id = :id";
                $stmtStock = $this->conn->prepare($queryStock);
                $stmtStock->bindParam(':cantidad', $item['cantidad']);
                $stmtStock->bindParam(':id', $item['id']);
                $stmtStock->execute();
            }

            // 4. SI ES A CRÉDITO, AUMENTAMOS LA DEUDA DEL CLIENTE
            if ($tipo_pago === 'Crédito' && !empty($cliente_id)) {
                $queryDeuda = "UPDATE clientes SET saldo = saldo + :total WHERE id = :cliente_id";
                $stmtDeuda = $this->conn->prepare($queryDeuda);
                $stmtDeuda->bindParam(':total', $total);
                $stmtDeuda->bindParam(':cliente_id', $cliente_id);
                $stmtDeuda->execute();
            }

            // 5. Si todo salió bien, confirmamos los cambios en la BD
            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            // Si algo falló, deshacemos todos los cambios
            $this->conn->rollBack();
            return false;
        }
    }

    public function obtenerHistorial() {
        // Hacemos un LEFT JOIN para traer el nombre del cliente (si lo tiene)
        $query = "SELECT v.id, v.fecha, v.total, u.nombre AS cajero, c.nombre AS cliente 
                  FROM ventas v 
                  INNER JOIN usuarios u ON v.usuario_id = u.id 
                  LEFT JOIN clientes c ON v.cliente_id = c.id
                  ORDER BY v.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para reportes por periodo (hoy, semana, mes)
    public function obtenerVentasPorPeriodo($periodo) {
        $where = "1=1";
        if ($periodo == 'hoy') {
            $where = "DATE(v.fecha) = CURDATE()";
        } elseif ($periodo == 'semana') {
            $where = "YEARWEEK(v.fecha, 1) = YEARWEEK(CURDATE(), 1)";
        } elseif ($periodo == 'mes') {
            $where = "YEAR(v.fecha) = YEAR(CURDATE()) AND MONTH(v.fecha) = MONTH(CURDATE())";
        }

        $query = "SELECT v.id, v.fecha, v.total, u.nombre AS cajero, c.nombre AS cliente 
                  FROM ventas v 
                  INNER JOIN usuarios u ON v.usuario_id = u.id 
                  LEFT JOIN clientes c ON v.cliente_id = c.id 
                  WHERE $where
                  ORDER BY v.id DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>