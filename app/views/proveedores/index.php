<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Proveedores - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between mb-4">
            <h3><i class="bi bi-truck"></i> Directorio de Proveedores</h3>
            <a href="index.php?route=dashboard" class="btn btn-secondary">Volver al Inicio</a>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalProveedor">
                    <i class="bi bi-plus-circle"></i> Nuevo Proveedor
                </button>
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Dirección</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($proveedores as $p): ?>
                        <tr>
                            <td><?= $p->getId() ?></td>
                            <td><?= htmlspecialchars($p->getNombre()) ?></td>
                            <td><?= htmlspecialchars($p->getTelefono()) ?></td>
                            <td><?= htmlspecialchars($p->getEmail()) ?></td>
                            <td><?= htmlspecialchars($p->getDireccion()) ?></td>
                            <td><button class="btn btn-sm btn-danger" onclick="eliminarProveedor(<?= $p->getId() ?>)"><i class="bi bi-trash"></i></button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modalProveedor" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white"><h5 class="modal-title">Nuevo Proveedor</h5></div>
                <div class="modal-body">
                    <div class="mb-2"><label>Nombre</label><input type="text" id="nombre" class="form-control" required></div>
                    <div class="mb-2"><label>Teléfono</label><input type="text" id="telefono" class="form-control"></div>
                    <div class="mb-2"><label>Email</label><input type="email" id="email" class="form-control"></div>
                    <div class="mb-2"><label>Dirección</label><input type="text" id="direccion" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" onclick="guardarProveedor()">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function guardarProveedor() {
            const data = {
                nombre: document.getElementById('nombre').value,
                telefono: document.getElementById('telefono').value,
                email: document.getElementById('email').value,
                direccion: document.getElementById('direccion').value
            };
            fetch('index.php?route=proveedores/guardar', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            }).then(r => r.json()).then(res => { if(res.status === 'success') window.location.reload(); });
        }
        function eliminarProveedor(id) {
            if(confirm('¿Eliminar proveedor?')) {
                fetch('index.php?route=proveedores/eliminar', {
                    method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id})
                }).then(r => r.json()).then(res => { if(res.status === 'success') window.location.reload(); });
            }
        }
    </script>
</body>
</html>