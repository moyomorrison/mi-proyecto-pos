<?php
// app/dao/UsuarioDAO.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioDAO {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function login($email, $password) {
        $query = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':email' => $email]);

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si existe el usuario y la contraseña coincide
        if ($fila && password_verify($password, $fila['password'])) {
            return new Usuario($fila);
        }

        return false;
    }

    public function existeEmail($email) {
        $query = "SELECT id FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':email' => $email]);
        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 1. Listar todos los usuarios (sin exponer el campo password)
    public function obtenerTodos() {
        $query = "SELECT id, nombre, email, rol FROM usuarios ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $usuarios = [];
        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $usuarios[] = new Usuario($fila);
        }
        return $usuarios;
    }

    // 2. Obtener un usuario específico por su ID
    public function obtenerPorId($id) {
        $query = "SELECT id, nombre, email, rol FROM usuarios WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);

        if ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new Usuario($fila);
        }
        return null;
    }

    // 3. Insertar nuevo usuario
    public function insertar($datos) {
        $query = "INSERT INTO usuarios (nombre, email, password, rol) 
                  VALUES (:nombre, :email, :password, :rol)";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':nombre'   => $datos['nombre'],
            ':email'    => $datos['email'],
            ':password' => password_hash($datos['password'], PASSWORD_DEFAULT),
            ':rol'      => $datos['rol']
        ]);
    }

    // 4. Actualizar usuario
    public function actualizar($datos) {
        $params = [
            ':nombre' => $datos['nombre'],
            ':email'  => $datos['email'],
            ':rol'    => $datos['rol'],
            ':id'     => $datos['id']
        ];

        if (!empty($datos['password'])) {
            $query = "UPDATE usuarios SET nombre = :nombre, email = :email, rol = :rol, password = :password WHERE id = :id";
            $params[':password'] = password_hash($datos['password'], PASSWORD_DEFAULT);
        } else {
            $query = "UPDATE usuarios SET nombre = :nombre, email = :email, rol = :rol WHERE id = :id";
        }

        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }

    // 5. Eliminar usuario
    public function eliminar($id) {
        $query = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    // 6. Guardar el token en la BD
    public function guardarToken($email, $token) {
        $query = "UPDATE usuarios SET token_recuperacion = :token, expiracion_token = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':token' => $token,
            ':email' => $email
        ]);
    }

    // 7. Verificar si el token es válido y no ha expirado
    public function validarToken($token) {
        $query = "SELECT * FROM usuarios WHERE token_recuperacion = :token AND expiracion_token > NOW() LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
    }

    // 8. Cambiar la contraseña usando el ID del usuario
    public function cambiarPassword($id, $nuevaPassword) {
        $query = "UPDATE usuarios SET password = :password, token_recuperacion = NULL, expiracion_token = NULL WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':password' => password_hash($nuevaPassword, PASSWORD_DEFAULT),
            ':id'       => $id
        ]);
    }
}