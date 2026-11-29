<!-- app/views/usuarios/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - Punto de Venta</title>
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
        <a href="index.php?route=ventas" class="menu-btn"><i class="bi bi-cart-plus text-success"></i> Nueva Venta</a>
        <a href="index.php?route=ventas/historial" class="menu-btn"><i class="bi bi-clock-history text-secondary"></i> Historial</a>
        <a href="index.php?route=productos" class="menu-btn"><i class="bi bi-box-seam text-secondary"></i> Productos</a>
        <a href="index.php?route=categorias" class="menu-btn"><i class="bi bi-tags text-secondary"></i> Categorías</a>
        <!-- BOTÓN ACTIVO -->
        <a href="index.php?route=usuarios" class="menu-btn bg-white border-bottom border-primary border-3 text-primary"><i class="bi bi-people text-primary"></i> Usuarios</a>
    </div>

    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-people"></i> Gestión de Usuarios y Cajeros</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUsuario" onclick="limpiarFormulario()">
                <i class="bi bi-person-plus"></i> Nuevo Usuario
            </button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Correo (Usuario)</th>
                            <th>Rol</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($usuarios as $user): ?>
                            <tr>
                                <td><?= $user->getId() ?></td>
                                <td><?= htmlspecialchars($user->getNombre()) ?></td>
                                <td><?= htmlspecialchars($user->getEmail()) ?></td>
                                <td>
                                    <span class="badge <?= $user->getRol() === 'Administrador' ? 'bg-danger' : 'bg-success' ?>">
                                        <?= htmlspecialchars($user->getRol()) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-warning" onclick="abrirModalEditar(<?= $user->getId() ?>)"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-danger" onclick="eliminarUsuario(<?= $user->getId() ?>)"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div class="modal fade" id="modalUsuario" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle"><i class="bi bi-person-plus"></i> Nuevo Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formUsuario">
                        <input type="hidden" id="usuario_id">
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" placeholder="Dejar en blanco para no cambiar">
                            <small class="text-muted" id="passHelp" style="display:none;">Si editas, deja vacío para mantener la actual.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rol</label>
                            <select class="form-select" id="rol" required>
                                <?php foreach($roles as $r): ?>
                                    <option value="<?= htmlspecialchars($r->getNombre()) ?>"><?= htmlspecialchars($r->getNombre()) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarOActualizar()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function limpiarFormulario() {
        document.getElementById('usuario_id').value = '';
        document.getElementById('nombre').value = '';
        document.getElementById('email').value = '';
        document.getElementById('password').value = '';
        document.getElementById('password').required = true;
        document.getElementById('passHelp').style.display = 'none';
        document.getElementById('rol').selectedIndex = 0;
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus"></i> Nuevo Usuario';
    }

    function abrirModalEditar(id) {
        fetch('index.php?route=usuarios/obtener&id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('usuario_id').value = data.id;
            document.getElementById('nombre').value = data.nombre;
            document.getElementById('email').value = data.email;
            document.getElementById('password').value = '';
            document.getElementById('password').required = false; // No obligatoria al editar
            document.getElementById('passHelp').style.display = 'block';
            document.getElementById('rol').value = data.rol;
            
            document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Usuario';
            var myModal = new bootstrap.Modal(document.getElementById('modalUsuario'));
            myModal.show();
        });
    }

    function guardarOActualizar() {
        const id = document.getElementById('usuario_id').value;
        const data = {
            id: id,
            nombre: document.getElementById('nombre').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
            rol: document.getElementById('rol').value
        };

        const url = id === '' ? 'index.php?route=usuarios/guardar' : 'index.php?route=usuarios/actualizar';

        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.status === 'success') {
                window.location.reload();
            } else {
                alert('Error: ' + (result.message || 'No se pudo guardar'));
            }
        });
    }

    function eliminarUsuario(id) {
        if (confirm('¿Eliminar a este usuario del sistema?')) {
            fetch('index.php?route=usuarios/eliminar', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') window.location.reload();
                else alert(result.message);
            });
        }
    }
    </script>
</body>
</html>