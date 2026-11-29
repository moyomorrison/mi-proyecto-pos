<?php
// public/index.php

session_start();
require_once __DIR__ . '/../config/database.php';

// NUEVA LÍNEA: Cargar Helpers
require_once __DIR__ . '/../app/helpers/Utilidades.php';

$route = $_GET['route'] ?? 'login';

switch ($route) {
    case 'login':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;

    case 'logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'dashboard':
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit();
        }
        require_once __DIR__ . '/../app/views/dashboard.php';
        break;

    // --- PRODUCTOS ---
    case 'productos':
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit();
        }
        require_once __DIR__ . '/../app/controllers/ProductoController.php';
        $controller = new ProductoController();
        $controller->index();
        break;

    case 'productos/guardar':
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit();
        }
        require_once __DIR__ . '/../app/controllers/ProductoController.php';
        $controller = new ProductoController();
        $controller->guardar();
        break;

    case 'productos/eliminar':
        require_once __DIR__ . '/../app/controllers/ProductoController.php';
        $controller = new ProductoController();
        $controller->eliminar();
        break;

    case 'productos/obtener':
        require_once __DIR__ . '/../app/controllers/ProductoController.php';
        $controller = new ProductoController();
        $controller->obtener();
        break;

    case 'productos/actualizar':
        require_once __DIR__ . '/../app/controllers/ProductoController.php';
        $controller = new ProductoController();
        $controller->actualizar();
        break;

    // --- ENTRADAS ---
    case 'entradas':
        require_once __DIR__ . '/../app/controllers/EntradaController.php';
        $controller = new EntradaController();
        $controller->index();
        break;

    case 'entradas/guardar':
        require_once __DIR__ . '/../app/controllers/EntradaController.php';
        $controller = new EntradaController();
        $controller->guardar();
        break;

    // --- CATEGORÍAS ---
    case 'categorias':
        require_once __DIR__ . '/../app/controllers/CategoriaController.php';
        $controller = new CategoriaController();
        $controller->index();
        break;

    case 'categorias/guardar':
        require_once __DIR__ . '/../app/controllers/CategoriaController.php';
        $controller = new CategoriaController();
        $controller->guardar();
        break;

    case 'categorias/eliminar':
        require_once __DIR__ . '/../app/controllers/CategoriaController.php';
        $controller = new CategoriaController();
        $controller->eliminar();
        break;

    // --- VENTAS ---
    case 'ventas':
        require_once __DIR__ . '/../app/controllers/VentaController.php';
        $controller = new VentaController();
        $controller->index();
        break;

    case 'ventas/procesar':
        require_once __DIR__ . '/../app/controllers/VentaController.php';
        $controller = new VentaController();
        $controller->procesar();
        break;

    case 'ventas/historial':
        require_once __DIR__ . '/../app/controllers/VentaController.php';
        $controller = new VentaController();
        $controller->historial();
        break;

    case 'ventas/excel':
        require_once __DIR__ . '/../app/controllers/VentaController.php';
        $controller = new VentaController();
        $controller->exportarExcel();
        break;

    case 'ventas/csv':
        require_once __DIR__ . '/../app/controllers/VentaController.php';
        $controller = new VentaController();
        $controller->exportarCSV();
        break;

    // --- USUARIOS ---
    case 'usuarios':
        require_once __DIR__ . '/../app/controllers/UsuarioController.php';
        $controller = new UsuarioController();
        $controller->index();
        break;

    case 'usuarios/guardar':
        require_once __DIR__ . '/../app/controllers/UsuarioController.php';
        $controller = new UsuarioController();
        $controller->guardar();
        break;

    case 'usuarios/obtener':
        require_once __DIR__ . '/../app/controllers/UsuarioController.php';
        $controller = new UsuarioController();
        $controller->obtener();
        break;

    case 'usuarios/actualizar':
        require_once __DIR__ . '/../app/controllers/UsuarioController.php';
        $controller = new UsuarioController();
        $controller->actualizar();
        break;

    case 'usuarios/eliminar':
        require_once __DIR__ . '/../app/controllers/UsuarioController.php';
        $controller = new UsuarioController();
        $controller->eliminar();
        break;

    // --- FTP ---
    case 'ftp':
        require_once __DIR__ . '/../app/controllers/FtpController.php';
        $controller = new FtpController();
        $controller->index();
        break;

    case 'ftp/conectar':
        require_once __DIR__ . '/../app/controllers/FtpController.php';
        $controller = new FtpController();
        $controller->conectar();
        break;

    case 'ftp/desconectar':
        require_once __DIR__ . '/../app/controllers/FtpController.php';
        $controller = new FtpController();
        $controller->desconectar();
        break;

    case 'ftp/subir':
        require_once __DIR__ . '/../app/controllers/FtpController.php';
        $controller = new FtpController();
        $controller->subir();
        break;

    case 'ftp/crear-carpeta':
        require_once __DIR__ . '/../app/controllers/FtpController.php';
        $controller = new FtpController();
        $controller->crearCarpeta();
        break;

    case 'ftp/eliminar':
        require_once __DIR__ . '/../app/controllers/FtpController.php';
        $controller = new FtpController();
        $controller->eliminar();
        break;

    case 'ftp/descargar':
        require_once __DIR__ . '/../app/controllers/FtpController.php';
        $controller = new FtpController();
        $controller->descargar();
        break;

        case 'recuperar':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->recuperar();
        break;

    case 'recuperar/procesar':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->procesarRecuperacion();
        break;

    case 'restablecer':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->restablecer();
        break;

    case 'restablecer/procesar':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->procesarRestablecer();
        break;

    case 'clientes':
        require_once __DIR__ . '/../app/controllers/ClienteController.php';
        $controller = new ClienteController(); $controller->index();
        break;
    case 'clientes/guardar':
        require_once __DIR__ . '/../app/controllers/ClienteController.php';
        $controller = new ClienteController(); $controller->guardar();
        break;
    case 'clientes/eliminar':
        require_once __DIR__ . '/../app/controllers/ClienteController.php';
        $controller = new ClienteController(); $controller->eliminar();
        break;

    case 'proveedores':
        require_once __DIR__ . '/../app/controllers/ProveedorController.php'; $c = new ProveedorController(); $c->index(); break;
    case 'proveedores/guardar':
        require_once __DIR__ . '/../app/controllers/ProveedorController.php'; $c = new ProveedorController(); $c->guardar(); break;
    case 'proveedores/eliminar':
        require_once __DIR__ . '/../app/controllers/ProveedorController.php'; $c = new ProveedorController(); $c->eliminar(); break;


        case 'reportes':
        require_once __DIR__ . '/../app/controllers/ReporteController.php'; 
        $c = new ReporteController(); $c->index(); 
        break;
    case 'reportes/excel':
        require_once __DIR__ . '/../app/controllers/ReporteController.php'; 
        $c = new ReporteController(); $c->exportarExcel(); 
        break;
    case 'reportes/csv':
        require_once __DIR__ . '/../app/controllers/ReporteController.php'; 
        $c = new ReporteController(); $c->exportarCSV(); 
        break;

    case 'configuracion':
        require_once __DIR__ . '/../app/controllers/ConfiguracionController.php'; $c = new ConfiguracionController(); $c->index(); break;
    case 'configuracion/guardar':
        require_once __DIR__ . '/../app/controllers/ConfiguracionController.php'; $c = new ConfiguracionController(); $c->guardarEmpresa(); break;
    case 'configuracion/password':
        require_once __DIR__ . '/../app/controllers/ConfiguracionController.php'; $c = new ConfiguracionController(); $c->cambiarPassword(); break;
    
    case 'clientes/pagar':
        require_once __DIR__ . '/../app/controllers/ClienteController.php'; $c = new ClienteController(); $c->pagar(); break;
     
        
    case 'almacenes':
        require_once __DIR__ . '/../app/controllers/AlmacenController.php'; $c = new AlmacenController(); $c->index(); break;
    case 'almacenes/guardar':
        require_once __DIR__ . '/../app/controllers/AlmacenController.php'; $c = new AlmacenController(); $c->guardarAlmacen(); break;
    case 'almacenes/transferir':
        require_once __DIR__ . '/../app/controllers/AlmacenController.php'; $c = new AlmacenController(); $c->transferir(); break;
    
    
    case 'roles':
        require_once __DIR__ . '/../app/controllers/RolController.php'; $c = new RolController(); $c->index(); break;
    case 'roles/guardar':
        require_once __DIR__ . '/../app/controllers/RolController.php'; $c = new RolController(); $c->guardar(); break;
    case 'roles/eliminar':
        require_once __DIR__ . '/../app/controllers/RolController.php'; $c = new RolController(); $c->eliminar(); break;
    
    default:
        echo "<h1 style='text-align:center; margin-top:50px;'>404 - Página no encontrada</h1>";
        break;
}