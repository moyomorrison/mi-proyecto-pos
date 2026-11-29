<!-- app/views/ftp/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador FTP - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .topbar { background: #e9ecef; border-bottom: 2px solid #dee2e6; padding: 5px 15px; }
        .menu-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; color: #495057; text-decoration: none; font-size: 0.8rem; padding: 8px 15px; border-right: 1px solid #ced4da; transition: background 0.2s; }
        .menu-btn:hover { background-color: #dee2e6; color: #000; }
        .menu-btn i { font-size: 1.8rem; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="d-flex justify-content-between align-items-center topbar">
        <div class="d-flex align-items-center"><i class="bi bi-shop fs-4 me-2 text-primary"></i><strong>MI NEGOCIO POS</strong></div>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-bold"><i class="bi bi-person-circle"></i> <?= $_SESSION['user_name'] ?></span>
            <a href="index.php?route=logout" class="btn btn-sm btn-outline-danger">Salir</a>
        </div>
    </div>

    <div class="d-flex flex-wrap bg-light border-bottom shadow-sm">
        <a href="index.php?route=dashboard" class="menu-btn"><i class="bi bi-house text-secondary"></i> Inicio</a>
        <a href="index.php?route=ftp" class="menu-btn bg-white border-bottom border-info border-3 text-info">
            <i class="bi bi-server text-info"></i> Servidor FTP
        </a>
    </div>

    <div class="container-fluid p-4">
        <h3 class="mb-4"><i class="bi bi-server"></i> Administración Remota (FTP)</h3>
        
        <?php if(!$conectado): ?>
            <!-- FORMULARIO DE CONEXIÓN -->
            <div class="card shadow-sm border-0 mb-4 col-md-8 mx-auto">
                <div class="card-header bg-dark text-white"><i class="bi bi-plug"></i> Iniciar Sesión FTP</div>
                <div class="card-body">
                    <form method="POST" action="index.php?route=ftp/conectar" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Host FTP</label>
                            <input type="text" name="host" class="form-control" placeholder="ftp.dlptest.com" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="user" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="pass" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Conectar</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- PANEL DE CONTROL FTP CONECTADO -->
            <div class="alert alert-success d-flex justify-content-between align-items-center">
                <span><i class="bi bi-check-circle"></i> Conectado a <b><?= $_SESSION['ftp_host'] ?></b> como <b><?= $_SESSION['ftp_user'] ?></b></span>
                <a href="index.php?route=ftp/desconectar" class="btn btn-sm btn-danger"><i class="bi bi-x-circle"></i> Desconectar</a>
            </div>

            <div class="row mb-4">
                <!-- FORMULARIO SUBIR ARCHIVO -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5><i class="bi bi-cloud-upload"></i> Subir Archivo</h5>
                            <form method="POST" action="index.php?route=ftp/subir" enctype="multipart/form-data" class="d-flex">
                                <input type="file" name="archivo" class="form-control me-2" required>
                                <button type="submit" class="btn btn-success"><i class="bi bi-upload"></i> Subir</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- FORMULARIO CREAR CARPETA -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5><i class="bi bi-folder-plus"></i> Crear Directorio</h5>
                            <form method="POST" action="index.php?route=ftp/crear-carpeta" class="d-flex">
                                <input type="text" name="nombre_carpeta" class="form-control me-2" placeholder="Nombre de la carpeta" required>
                                <button type="submit" class="btn btn-primary"><i class="bi bi-folder-plus"></i> Crear</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LISTA DE ARCHIVOS -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white"><i class="bi bi-folder"></i> Contenido del Directorio Raíz</div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th class="text-end pe-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($archivos)): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">El directorio está vacío o no se pudo leer.</td></tr>
                            <?php else: ?>
                                <?php foreach($archivos as $a): ?>
                                    <tr>
                                        <td>
                                            <?php if($a['es_carpeta']): ?>
                                                <i class="bi bi-folder-fill text-warning fs-5"></i> 
                                            <?php else: ?>
                                                <i class="bi bi-file-earmark-text text-primary fs-5"></i>
                                            <?php endif; ?>
                                            <?= htmlspecialchars($a['nombre']) ?>
                                        </td>
                                        <td><?= $a['es_carpeta'] ? 'Carpeta' : 'Archivo' ?></td>
                                        <td class="text-end pe-4">
                                            <?php if(!$a['es_carpeta']): ?>
                                                <a href="index.php?route=ftp/descargar&file=<?= urlencode($a['nombre']) ?>" class="btn btn-sm btn-info text-white" title="Descargar">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="index.php?route=ftp/eliminar&file=<?= urlencode($a['nombre']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar esto?')" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>