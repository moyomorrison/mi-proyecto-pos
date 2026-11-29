<?php
require_once __DIR__ . '/../dao/EmpresaDAO.php';
require_once __DIR__ . '/../dao/UsuarioDAO.php';

class ConfiguracionController {
    
    // 1. Mostrar la vista según el rol
    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?route=login"); exit(); }

        $empresaDAO = new EmpresaDAO();
        $empresa = $empresaDAO->obtenerDatos();

        // Si es administrador, mostramos la vista completa
        if ($_SESSION['user_rol'] === 'Administrador') {
            require_once __DIR__ . '/../views/configuracion/admin.php';
        } else {
            // Si es cajero, solo mostramos su perfil (cambiar contraseña)
            require_once __DIR__ . '/../views/configuracion/cajero.php';
        }
    }

    // 2. Guardar datos de la empresa (Solo Admin)
    public function guardarEmpresa() {
        if ($_SESSION['user_rol'] !== 'Administrador') { echo json_encode(['status' => 'error', 'message' => 'Acceso denegado']); exit(); }
        
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        if ($datos) { 
            $dao = new EmpresaDAO(); 
            echo json_encode(['status' => $dao->actualizar($datos) ? 'success' : 'error']); 
        }
    }

    // 3. Cambiar contraseña del usuario logueado (Todos)
    public function cambiarPassword() {
        $datos = json_decode(file_get_contents('php://input'), true);
        header('Content-Type: application/json');
        
        if ($datos && !empty($datos['password'])) {
            $usuarioDAO = new UsuarioDAO();
            // Usamos el método actualizar que ya teníamos, pasando solo la nueva pass
            $resultado = $usuarioDAO->actualizar([
                'id' => $_SESSION['user_id'],
                'nombre' => $_SESSION['user_name'], // Mantenemos el nombre actual
                'email' => $datos['email'], // El correo que tenga
                'rol' => $_SESSION['user_rol'], // Mantenemos el rol
                'password' => $datos['password'] // La nueva contraseña
            ]);
            echo json_encode(['status' => $resultado ? 'success' : 'error']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'La contraseña no puede estar vacía']);
        }
    }
}
?>