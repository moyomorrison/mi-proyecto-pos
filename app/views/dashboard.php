<!-- app/views/dashboard.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Punto de Venta</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        /* Barra superior */
        .topbar { background: #e9ecef; border-bottom: 2px solid #dee2e6; padding: 5px 15px; }
        
        /* Estilo de los botones del menú (como en el manual) */
        .menu-btn {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            color: #495057; text-decoration: none; font-size: 0.8rem; padding: 8px 15px;
            border-right: 1px solid #ced4da; transition: background 0.2s;
        }
        .menu-btn:hover { background-color: #dee2e6; color: #000; }
        .menu-btn i { font-size: 1.8rem; margin-bottom: 5px; }
        
        /* Colores de los iconos */
        .icon-venta { color: #198754; } /* Verde */
        .icon-admin { color: #0d6efd; } /* Azul */
        .icon-peligro { color: #dc3545; } /* Rojo */
    </style>
</head>
<body>

    <!-- Barra Superior (Información del usuario) -->
    <div class="d-flex justify-content-between align-items-center topbar">
        <div class="d-flex align-items-center">
            <i class="bi bi-shop fs-4 me-2 text-primary"></i>
            <strong>MI NEGOCIO POS</strong>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge bg-success me-3"><i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> En Línea</span>
            <span class="me-3 fw-bold"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <!-- Botón para borrar cookies (Prueba de concepto) -->
            <button onclick="borrarCookies()" class="btn btn-sm btn-outline-secondary me-2" title="Borrar Cookies">
                <i class="bi bi-trash"></i> Limpiar Cookies
            </button>
            <a href="index.php?route=logout" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i> Salir
            </a>
        </div>
    </div>

    <!-- Menú de Módulos -->
    <div class="d-flex flex-wrap bg-light border-bottom shadow-sm">
        <a href="index.php?route=dashboard" class="menu-btn bg-white border-bottom border-primary border-3 text-primary">
            <i class="bi bi-house icon-admin"></i> Inicio
        </a>
        
        <a href="index.php?route=ventas" class="menu-btn">
           <i class="bi bi-cart-plus icon-venta"></i> Nueva Venta
        </a>

        <a href="index.php?route=ventas/historial" class="menu-btn">
            <i class="bi bi-clock-history text-secondary"></i> Historial
        </a>

        <a href="index.php?route=productos" class="menu-btn">
            <i class="bi bi-box-seam icon-admin"></i> Productos
        </a>

        <a href="index.php?route=entradas" class="menu-btn">
            <i class="bi bi-box-arrow-in-down text-warning"></i> Entradas
        </a>

        <a href="index.php?route=almacenes" class="menu-btn">
            <i class="bi bi-building text-info"></i> Almacenes
        </a>
        
        <a href="index.php?route=categorias" class="menu-btn">
            <i class="bi bi-tags icon-admin"></i> Categorías
        </a>
        
        <a href="index.php?route=clientes" class="menu-btn">
            <i class="bi bi-people icon-admin"></i> Clientes
        </a>
        
        <a href="index.php?route=proveedores" class="menu-btn">
            <i class="bi bi-truck icon-admin"></i> Proveedores
        </a>
        
        <a href="index.php?route=reportes" class="menu-btn">
            <i class="bi bi-file-earmark-bar-graph icon-admin"></i> Reportes
        </a>

        <?php if (isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'Administrador'): ?>
        <a href="index.php?route=usuarios" class="menu-btn">
            <i class="bi bi-person-gear icon-admin"></i> Usuarios
        </a>
        <a href="index.php?route=roles" class="menu-btn">
            <i class="bi bi-person-badge icon-admin"></i> Roles
        </a>
        <a href="index.php?route=ftp" class="menu-btn">
            <i class="bi bi-server text-info"></i> FTP
        </a>
        <?php endif; ?>
        
        <a href="index.php?route=configuracion" class="menu-btn">
            <i class="bi bi-gear icon-peligro"></i> Configuración
        </a>
    </div>

    <!-- Área de trabajo (Aquí se cargará el contenido) -->
    <div class="container-fluid p-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <h1 class="display-5 text-muted mb-3"><i class="bi bi-grid-1x2"></i></h1>
                <h3>Bienvenido al Panel de Control</h3>
                <p class="text-muted">Selecciona una opción del menú superior para comenzar a trabajar.</p>
                <p class="text-success fw-bold">Sesión iniciada como: <?= htmlspecialchars($_SESSION['user_rol']) ?></p>
                
                <!-- PRUEBA DE LECTURA DE COOKIE -->
                <?php if(isset($_COOKIE['user_email'])): ?>
                    <div class="alert alert-info mt-3">
                        <i class="bi bi-cookie"></i> <strong>Prueba de Cookie:</strong> Recordamos que tu correo es <b><?= htmlspecialchars($_COOKIE['user_email']) ?></b>.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function borrarCookies() {
            // Borra la cookie manipulando document.cookie
            document.cookie = "user_email=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            alert("Cookie de correo eliminada correctamente.");
            window.location.reload();
        }
    </script>
</body>
</html>