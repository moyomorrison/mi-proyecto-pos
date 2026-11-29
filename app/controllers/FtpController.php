<?php
class FtpController {
    
    // Función auxiliar para conectar usando los datos de la sesión
    private function getConnection() {
        if (!isset($_SESSION['ftp_host'])) return null;
        
        // Quitamos los @ para ver qué error nos lanza PHP
        $conn_id = ftp_connect($_SESSION['ftp_host'], 21, 10); // 10 segundos de espera máximo
        
        if ($conn_id) {
            $login = ftp_login($conn_id, $_SESSION['ftp_user'], $_SESSION['ftp_pass']);
            if ($login) {
                ftp_pasv($conn_id, true); // Modo pasivo
                return $conn_id;
            } else {
                echo "<div class='alert alert-danger'><b>Error en la conexión:</b> El usuario o la contraseña son incorrectos en el servidor FTP.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'><b>Error en la conexión:</b> No se pudo conectar al host FTP. Revisa el nombre del host o tu conexión a internet.</div>";
        }
        return null;
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit();
        }
        
        $archivos = [];
        $conectado = false;

        // Si ya hay sesión FTP, listamos los archivos
        if (isset($_SESSION['ftp_host'])) {
            $conn_id = $this->getConnection();
            if ($conn_id) {
                $conectado = true;
                $lista = ftp_nlist($conn_id, ".");
                if ($lista) {
                    foreach ($lista as $item) {
                        // Evitar mostrar los "." y ".."
                        if ($item != "." && $item != "..") {
                            $size = ftp_size($conn_id, $item);
                            $archivos[] = [
                                'nombre' => basename($item), // <-- Esto quita el "./"
                                'es_carpeta' => ($size == -1) // Si el tamaño es -1, es una carpeta
                            ];
                        }
                    }
                }
                ftp_close($conn_id);
            } else {
                unset($_SESSION['ftp_host']); // Limpiar si falló
            }
        }

        require_once __DIR__ . '/../views/ftp/index.php';
    }

    public function conectar() {
        if (isset($_POST['host'])) {
            $_SESSION['ftp_host'] = $_POST['host'];
            $_SESSION['ftp_user'] = $_POST['user'];
            $_SESSION['ftp_pass'] = $_POST['pass'];
        }
        header("Location: index.php?route=ftp");
    }

    public function desconectar() {
        unset($_SESSION['ftp_host']);
        unset($_SESSION['ftp_user']);
        unset($_SESSION['ftp_pass']);
        header("Location: index.php?route=ftp");
    }

    public function subir() {
        if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
            $conn_id = $this->getConnection();
            if ($conn_id) {
                $temp = $_FILES['archivo']['tmp_name'];
                $nombre = basename($_FILES['archivo']['name']);
                @ftp_put($conn_id, $nombre, $temp, FTP_BINARY);
                ftp_close($conn_id);
            }
        }
        header("Location: index.php?route=ftp");
    }

    public function eliminar() {
        if (isset($_GET['file'])) {
            $conn_id = $this->getConnection();
            if ($conn_id) {
                $archivo = $_GET['file'];
                // Intentar borrar como archivo, si falla, intentar borrar como carpeta
                if (!@ftp_delete($conn_id, $archivo)) {
                    @ftp_rmdir($conn_id, $archivo);
                }
                ftp_close($conn_id);
            }
        }
        header("Location: index.php?route=ftp");
    }

    public function crearCarpeta() {
        if (isset($_POST['nombre_carpeta']) && !empty($_POST['nombre_carpeta'])) {
            $conn_id = $this->getConnection();
            if ($conn_id) {
                @ftp_mkdir($conn_id, $_POST['nombre_carpeta']);
                ftp_close($conn_id);
            }
        }
        header("Location: index.php?route=ftp");
    }

    public function descargar() {
        if (isset($_GET['file'])) {
            $conn_id = $this->getConnection();
            if ($conn_id) {
                $archivo = $_GET['file'];
                $temp = tempnam(sys_get_temp_dir(), 'ftp_');
                
                if (@ftp_get($conn_id, $temp, $archivo, FTP_BINARY)) {
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
                    readfile($temp);
                    unlink($temp);
                    ftp_close($conn_id);
                    exit();
                }
                ftp_close($conn_id);
            }
        }
    }
}
?>