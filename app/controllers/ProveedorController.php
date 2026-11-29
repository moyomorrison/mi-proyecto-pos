<?php
require_once __DIR__ . '/../dao/ProveedorDAO.php';
class ProveedorController {
    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?route=login"); exit(); }
        $dao = new ProveedorDAO();
        $proveedores = $dao->obtenerTodos();
        require_once __DIR__ . '/../views/proveedores/index.php';
    }
    public function guardar() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if ($datos) { $dao = new ProveedorDAO(); echo json_encode(['status' => $dao->insertar($datos) ? 'success' : 'error']); }
    }
    public function eliminar() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if (isset($datos['id'])) { $dao = new ProveedorDAO(); echo json_encode(['status' => $dao->eliminar($datos['id']) ? 'success' : 'error']); }
    }
}
?>