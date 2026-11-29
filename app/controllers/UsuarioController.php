<?php
require_once __DIR__ . '/../dao/UsuarioDAO.php';

class UsuarioController {
    
    public function index() {
        // Seguridad: Solo el Administrador puede ver esto
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'Administrador') {
            header("Location: index.php?route=dashboard");
            exit();
        }

        $usuarioDAO = new UsuarioDAO();
        $usuarios = $usuarioDAO->obtenerTodos();

        require_once __DIR__ . '/../dao/RolDAO.php';
        $rolDAO = new RolDAO();
        $roles = $rolDAO->obtenerTodos(); // <-- NUEVO

        require_once __DIR__ . '/../views/usuarios/index.php';
    }

    public function guardar() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'Administrador') exit();
        
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if ($datos) {
            $usuarioDAO = new UsuarioDAO();
            if ($usuarioDAO->insertar($datos)) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'El correo ya existe o hubo un error']);
            }
        }
    }

    public function obtener() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'Administrador') exit();
        header('Content-Type: application/json');

        if (isset($_GET['id'])) {
            $usuarioDAO = new UsuarioDAO();
            $user = $usuarioDAO->obtenerPorId($_GET['id']);
            if ($user) {
                echo json_encode([
                    'id' => $user->getId(),
                    'nombre' => $user->getNombre(),
                    'email' => $user->getEmail(),
                    'rol' => $user->getRol()
                ]);
            }
        }
    }

    public function actualizar() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'Administrador') exit();
        
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if ($datos) {
            $usuarioDAO = new UsuarioDAO();
            if ($usuarioDAO->actualizar($datos)) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
    }

    public function eliminar() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'Administrador') exit();
        
        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if (isset($datos['id'])) {
            // Evitar que el admin se elimine a sí mismo
            if ($datos['id'] == $_SESSION['user_id']) {
                echo json_encode(['status' => 'error', 'message' => 'No puedes eliminarte a ti mismo']);
                return;
            }

            $usuarioDAO = new UsuarioDAO();
            if ($usuarioDAO->eliminar($datos['id'])) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
    }
}
?>