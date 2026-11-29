<?php
require_once __DIR__ . '/../dao/RolDAO.php';

class RolController {
    public function index() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'Administrador') { header("Location: index.php?route=dashboard"); exit(); }
        $dao = new RolDAO();
        $roles = $dao->obtenerTodos();
        require_once __DIR__ . '/../views/roles/index.php';
    }

    public function guardar() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if ($datos && !empty($datos['nombre'])) {
            $dao = new RolDAO();
            echo json_encode(['status' => $dao->insertar($datos['nombre']) ? 'success' : 'error']);
        }
    }

    public function eliminar() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if (isset($datos['id'])) {
            $dao = new RolDAO();
            echo json_encode(['status' => $dao->eliminar($datos['id']) ? 'success' : 'error']);
        }
    }
}
?>