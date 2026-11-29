<?php
require_once __DIR__ . '/../dao/UsuarioDAO.php';
require_once __DIR__ . '/../helpers/Utilidades.php'; // Aseguramos que cargue el Helper

class AuthController {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $usuarioDAO = new UsuarioDAO();
            $usuario = $usuarioDAO->login($email, $password);

            if ($usuario) {
                // Iniciar sesión y guardar datos
                $_SESSION['user_id'] = $usuario->getId();
                $_SESSION['user_name'] = $usuario->getNombre();
                $_SESSION['empresa_id'] = $usuario->getEmpresaId();
                $_SESSION['user_rol'] = $usuario->getRol();
                $_SESSION['user_email'] = $usuario->getEmail(); // Útil para el módulo de configuración
                
                // LÓGICA DE LA COOKIE
                if (isset($_POST['recordarme'])) {
                    // Establecer cookie por 30 días (86400 seg * 30)
                    setcookie('user_email', $email, time() + (86400 * 30), "/");
                } else {
                    // Si no marca la casilla, eliminamos la cookie si existía
                    if (isset($_COOKIE['user_email'])) {
                        setcookie('user_email', '', time() - 3600, "/");
                    }
                }
                
                // Usando el Helper
                Utilidades::redireccionar('index.php?route=dashboard');
            } else {
                $error = "El correo o la contraseña son incorrectos.";
            }
        }
        // Cargar la vista
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        // Usando el Helper
        Utilidades::redireccionar('index.php?route=login');
    }

    // 1. Mostrar formulario de recuperar
    public function recuperar() {
        require_once __DIR__ . '/../views/auth/recuperar.php';
    }

    // 2. Procesar y enviar el correo
    public function procesarRecuperacion() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $usuarioDAO = new UsuarioDAO();
            
            // Buscar si el correo existe
            if ($usuarioDAO->existeEmail($email)) {
                // Generar un token único
                $token = bin2hex(random_bytes(50));
                $usuarioDAO->guardarToken($email, $token);

                // CONFIGURACIÓN DE PHPMAILER
                require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
                require_once __DIR__ . '/../libs/PHPMailer/src/SMTP.php';
                require_once __DIR__ . '/../libs/PHPMailer/src/Exception.php';

                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'proyectotecnologico95@gmail.com'; // Tu correo configurado
                    $mail->Password   = 'ctwfjkcjnwsqutey'; // Tu contraseña de aplicación
                    $mail->SMTPSecure = 'tls';
                    $mail->Port       = 587;

                    $mail->setFrom('proyectotecnologico95@gmail.com', 'Mi Negocio POS');
                    $mail->addAddress($email);
                    $mail->isHTML(true);
                    $mail->Subject = 'Recuperación de Contraseña - POS';
                    
                    $link = "http://localhost/mi-proyecto/public/index.php?route=restablecer&token=" . $token;
                    $mail->Body = "Haz clic en el siguiente enlace para restablecer tu contraseña:<br><br><a href='$link'>Restablecer Contraseña</a><br><br>Este enlace expira en 1 hora.";
                    
                    $mail->send();
                    $mensaje = "Se ha enviado un correo con las instrucciones a $email.";
                } catch (Exception $e) {
                    $error = "Error al enviar el correo: {$mail->ErrorInfo}";
                }
            } else {
                $error = "El correo electrónico no está registrado.";
            }
        }
        require_once __DIR__ . '/../views/auth/recuperar.php';
    }

    // 3. Mostrar formulario de nueva contraseña
    public function restablecer() {
        $token = $_GET['token'] ?? '';
        require_once __DIR__ . '/../views/auth/restablecer.php';
    }

    // 4. Guardar la nueva contraseña
    public function procesarRestablecer() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $token = $_POST['token'];
            $password = $_POST['password'];
            
            $usuarioDAO = new UsuarioDAO();
            $user = $usuarioDAO->validarToken($token);

            if ($user) {
                $usuarioDAO->cambiarPassword($user['id'], $password);
                // Usando el Helper
                Utilidades::redireccionar('index.php?route=login');
            } else {
                $error = "El enlace es inválido o ha expirado. Solicita uno nuevo.";
            }
        }
        require_once __DIR__ . '/../views/auth/restablecer.php';
    }
}
?>