<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Roles - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-4">
            <h3><i class="bi bi-person-badge"></i> Gestión de Roles del Sistema</h3>
            <a href="index.php?route=dashboard" class="btn btn-secondary">Volver al Inicio</a>
        </div>

        <div class="card shadow-sm border-0 col-md-8">
            <div class="card-body">
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalRol">
                    <i class="bi bi-plus-circle"></i> Nuevo Rol
                </button>
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Nombre del Rol</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($roles as $r): ?>
                        <tr>
                            <td><?= $r->getId() ?></td>
                            <td><?= htmlspecialchars($r->getNombre()) ?></td>
                            <td>
                                <?php if($r->getNombre() !== 'Administrador'): // Evitar borrar el rol principal ?>
                                <button class="btn btn-sm btn-danger" onclick="eliminarRol(<?= $r->getId() ?>)"><i class="bi bi-trash"></i></button>
                                <?php else: ?>
                                <span class="badge bg-secondary">Protegido</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Nuevo Rol -->
    <div class="modal fade" id="modalRol" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white"><h5 class="modal-title">Nuevo Rol</h5></div>
                <div class="modal-body">
                    <div class="mb-3"><label>Nombre del Rol (Ej: Almacenista, Gerente)</label><input type="text" id="nombre_rol" class="form-control" required></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" onclick="guardarRol()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function guardarRol() {
            const nombre = document.getElementById('nombre_rol').value;
            if(!nombre) return alert('Escribe un nombre');
            fetch('index.php?route=roles/guardar', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({nombre: nombre})
            }).then(r => r.json()).then(res => { if(res.status === 'success') window.location.reload(); });
        }
        function eliminarRol(id) {
            if(confirm('¿Eliminar este rol?')) {
                fetch('index.php?route=roles/eliminar', {
                    method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id})
                }).then(r => r.json()).then(res => { if(res.status === 'success') window.location.reload(); });
            }
        }
    </script>
</body>
</html>