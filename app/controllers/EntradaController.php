<?php
require_once __DIR__ . '/../dao/ProductoDAO.php';

class EntradaController {
    
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit();
        }
        $productoDAO = new ProductoDAO();
        $productos = $productoDAO->obtenerTodos();
        require_once __DIR__ . '/../views/entradas/index.php';
    }

    public function guardar() {
        if (!isset($_SESSION['user_id'])) exit();
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if ($datos && isset($datos['producto_id']) && isset($datos['cantidad'])) {
            $productoDAO = new ProductoDAO();
            if ($productoDAO->sumarStock($datos['producto_id'], $datos['cantidad'])) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
    }
}
?>