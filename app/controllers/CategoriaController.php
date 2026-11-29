<?php
require_once __DIR__ . '/../dao/CategoriaDAO.php';

class CategoriaController {
    
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit();
        }
        $categoriaDAO = new CategoriaDAO();
        $categorias = $categoriaDAO->obtenerTodas();
        require_once __DIR__ . '/../views/categorias/index.php';
    }

    public function guardar() {
        if (!isset($_SESSION['user_id'])) exit();
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if (isset($datos['nombre']) && !empty($datos['nombre'])) {
            $categoriaDAO = new CategoriaDAO();
            if ($categoriaDAO->insertar($datos['nombre'])) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'El nombre es obligatorio']);
        }
    }

    public function eliminar() {
        if (!isset($_SESSION['user_id'])) exit();
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if (isset($datos['id'])) {
            $categoriaDAO = new CategoriaDAO();
            if ($categoriaDAO->eliminar($datos['id'])) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
    }
}
?>