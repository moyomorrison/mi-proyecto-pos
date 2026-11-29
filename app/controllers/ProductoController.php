<?php
require_once __DIR__ . '/../dao/ProductoDAO.php';

class ProductoController {
    
    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?route=login"); exit(); }
        
        $productoDAO = new ProductoDAO();
        $productos = $productoDAO->obtenerTodos();

        require_once __DIR__ . '/../dao/CategoriaDAO.php';
        $categoriaDAO = new CategoriaDAO();
        $categorias = $categoriaDAO->obtenerTodas();

        // NUEVO: Traemos los proveedores
        require_once __DIR__ . '/../dao/ProveedorDAO.php';
        $proveedorDAO = new ProveedorDAO();
        $proveedores = $proveedorDAO->obtenerTodos();

        require_once __DIR__ . '/../views/productos/index.php';
    }

    public function guardar() {
        if (!isset($_SESSION['user_id'])) exit();
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if ($datos) {
            $productoDAO = new ProductoDAO();
            if ($productoDAO->insertar($datos)) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error en BD']);
            }
        }
    }

    public function eliminar() {
        if (!isset($_SESSION['user_id'])) exit();
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if (isset($datos['id'])) {
            $productoDAO = new ProductoDAO();
            if ($productoDAO->eliminar($datos['id'])) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
    }

    // NUEVO: Obtener datos de un producto para el modal
    public function obtener() {
        if (!isset($_SESSION['user_id'])) exit();
        header('Content-Type: application/json');

        if (isset($_GET['id'])) {
            $productoDAO = new ProductoDAO();
            $prod = $productoDAO->obtenerPorId($_GET['id']);
            
            if ($prod) {
                echo json_encode([
                    'id' => $prod->getId(),
                    'codigo_barras' => $prod->getCodigoBarras(),
                    'nombre' => $prod->getNombre(),
                    'precio_compra' => $prod->getPrecioCompra(),
                    'precio_venta' => $prod->getPrecioVenta(),
                    'existencia' => $prod->getExistencia()
                ]);
            } else {
                echo json_encode(['error' => 'No encontrado']);
            }
        }
    }

    // NUEVO: Guardar los cambios del producto
    public function actualizar() {
        if (!isset($_SESSION['user_id'])) exit();
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if ($datos) {
            $productoDAO = new ProductoDAO();
            if ($productoDAO->actualizar($datos)) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
    }
}
?>