<?php
require_once __DIR__ . '/../dao/ClienteDAO.php';

class ClienteController {
    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?route=login"); exit(); }
        $dao = new ClienteDAO();
        $clientes = $dao->obtenerTodos();
        require_once __DIR__ . '/../views/clientes/index.php';
    }

    public function guardar() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if ($datos) {
            $dao = new ClienteDAO();
            echo json_encode(['status' => $dao->insertar($datos) ? 'success' : 'error']);
        }
    }

    public function eliminar() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if (isset($datos['id'])) {
            $dao = new ClienteDAO();
            echo json_encode(['status' => $dao->eliminar($datos['id']) ? 'success' : 'error']);
        }
    }

    public function pagar() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if (isset($datos['id']) && isset($datos['monto'])) {
            $dao = new ClienteDAO();
            echo json_encode(['status' => $dao->registrarPago($datos['id'], $datos['monto']) ? 'success' : 'error']);
        }
    }
}
?>