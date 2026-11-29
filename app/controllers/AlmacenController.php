<?php
require_once __DIR__ . '/../dao/AlmacenDAO.php';
require_once __DIR__ . '/../dao/TransferenciaDAO.php';
require_once __DIR__ . '/../dao/ProductoDAO.php';

class AlmacenController {
    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?route=login"); exit(); }
        
        $almacenDAO = new AlmacenDAO();
        $transferenciaDAO = new TransferenciaDAO();
        $productoDAO = new ProductoDAO();

        $almacenes = $almacenDAO->obtenerTodos();
        $productos = $productoDAO->obtenerTodos();
        $historial = $transferenciaDAO->obtenerHistorial();

        require_once __DIR__ . '/../views/almacenes/index.php';
    }

    public function guardarAlmacen() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if ($datos) {
            $dao = new AlmacenDAO();
            echo json_encode(['status' => $dao->insertar($datos) ? 'success' : 'error']);
        }
    }

    public function transferir() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if ($datos) {
            $dao = new TransferenciaDAO();
            echo json_encode(['status' => $dao->registrar($datos) ? 'success' : 'error']);
        }
    }
}
?>