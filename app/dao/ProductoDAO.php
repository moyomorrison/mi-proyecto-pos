<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Producto.php';

class ProductoDAO {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function obtenerTodos() {
        $query = "SELECT p.*, c.nombre AS categoria_nombre, pr.nombre AS proveedor_nombre 
                  FROM productos p 
                  LEFT JOIN categorias c ON p.categoria_id = c.id 
                  LEFT JOIN proveedores pr ON p.proveedor_id = pr.id
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $productos = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = new Producto($fila);
        }
        return $productos;
    }

    public function insertar($datos) {
        $query = "INSERT INTO productos (codigo_barras, nombre, categoria_id, proveedor_id, precio_compra, precio_venta, existencia) 
                  VALUES (:codigo, :nombre, :categoria_id, :proveedor_id, :p_compra, :p_venta, :existencia)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':codigo', $datos['codigo_barras']);
        $stmt->bindParam(':nombre', $datos['nombre']);
        $stmt->bindParam(':categoria_id', $datos['categoria_id']);
        $stmt->bindParam(':proveedor_id', $datos['proveedor_id']);
        $stmt->bindParam(':p_compra', $datos['precio_compra']);
        $stmt->bindParam(':p_venta', $datos['precio_venta']);
        $stmt->bindParam(':existencia', $datos['existencia']);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $query = "DELETE FROM productos WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM productos WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        if ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new Producto($fila);
        }
        return null;
    }

    public function actualizar($datos) {
        $query = "UPDATE productos SET 
                    codigo_barras = :codigo, nombre = :nombre, categoria_id = :categoria_id, 
                    proveedor_id = :proveedor_id, precio_compra = :p_compra, precio_venta = :p_venta, existencia = :existencia 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':codigo', $datos['codigo_barras']);
        $stmt->bindParam(':nombre', $datos['nombre']);
        $stmt->bindParam(':categoria_id', $datos['categoria_id']);
        $stmt->bindParam(':proveedor_id', $datos['proveedor_id']);
        $stmt->bindParam(':p_compra', $datos['precio_compra']);
        $stmt->bindParam(':p_venta', $datos['precio_venta']);
        $stmt->bindParam(':existencia', $datos['existencia']);
        $stmt->bindParam(':id', $datos['id']);
        return $stmt->execute();
    }

    // Método para sumar stock (Entrada de mercancía)
    public function sumarStock($id, $cantidad) {
        $query = "UPDATE productos SET existencia = existencia + :cantidad WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cantidad', $cantidad);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function obtenerBajoStock() {
        $stmt = $this->conn->prepare("SELECT * FROM productos WHERE existencia <= stock_minimo ORDER BY existencia ASC");
        $stmt->execute();
        $prods = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) { $prods[] = new Producto($fila); }
        return $prods;
    }
}
?>