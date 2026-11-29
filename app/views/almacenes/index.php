<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Almacenes - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between mb-4">
            <h3><i class="bi bi-building"></i> Gestión de Almacenes y Transferencias</h3>
            <a href="index.php?route=dashboard" class="btn btn-secondary">Volver al Inicio</a>
        </div>

        <div class="row">
            <!-- COLUMNA IZQUIERDA: Almacenes y Transferencias -->
            <div class="col-md-5">
                <!-- Lista de Almacenes -->
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-shop"></i> Mis Almacenes</h5>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAlmacen"><i class="bi bi-plus-circle"></i> Nuevo</button>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <?php foreach($almacenes as $a): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div><b><?= $a->getNombre() ?></b><br><small class="text-muted"><?= $a->getUbicacion() ?></small></div>
                                    <span class="badge bg-secondary">ID: <?= $a->getId() ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Formulario de Transferencia -->
                <div class="card shadow-sm border-0 border-top border-4 border-primary">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-arrow-left-right text-primary"></i> Realizar Transferencia</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label>Producto</label>
                            <select id="prod_id" class="form-select">
                                <?php foreach($productos as $p): ?>
                                    <option value="<?= $p->getId() ?>"><?= $p->getNombre() ?> (Stock Global: <?= $p->getExistencia() ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <label>Origen</label>
                                <select id="origen" class="form-select">
                                    <?php foreach($almacenes as $a): ?>
                                        <option value="<?= $a->getId() ?>"><?= $a->getNombre() ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label>Destino</label>
                                <select id="destino" class="form-select">
                                    <?php foreach($almacenes as $a): ?>
                                        <option value="<?= $a->getId() ?>"><?= $a->getNombre() ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Cantidad a mover</label>
                            <input type="number" id="cantidad" class="form-control" min="1" value="1">
                        </div>
                        <button class="btn btn-primary w-100" onclick="transferir()"><i class="bi bi-arrow-left-right"></i> Transferir Stock</button>
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: Historial de Transferencias -->
            <div class="col-md-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Historial de Movimientos entre Almacenes</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr><th>Fecha</th><th>Producto</th><th>Origen</th><th>Destino</th><th>Cant.</th></tr>
                            </thead>
                            <tbody>
                                <?php if(empty($historial)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">No hay transferencias registradas.</td></tr>
                                <?php else: ?>
                                    <?php foreach($historial as $h): ?>
                                    <tr>
                                        <td><?= date('d/m/Y H:i', strtotime($h['fecha'])) ?></td>
                                        <td><?= htmlspecialchars($h['producto']) ?></td>
                                        <td><span class="badge bg-danger"><?= htmlspecialchars($h['origen']) ?></span></td>
                                        <td><span class="badge bg-success"><?= htmlspecialchars($h['destino']) ?></span></td>
                                        <td class="fw-bold text-center"><?= $h['cantidad'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Nuevo Almacén -->
    <div class="modal fade" id="modalAlmacen" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white"><h5 class="modal-title">Nuevo Almacén / Bodega</h5></div>
                <div class="modal-body">
                    <div class="mb-2"><label>Nombre</label><input type="text" id="nombre" class="form-control"></div>
                    <div class="mb-2"><label>Ubicación</label><input type="text" id="ubicacion" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" onclick="guardarAlmacen()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function guardarAlmacen() {
            const data = { nombre: document.getElementById('nombre').value, ubicacion: document.getElementById('ubicacion').value };
            fetch('index.php?route=almacenes/guardar', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            }).then(r => r.json()).then(res => { if(res.status === 'success') window.location.reload(); });
        }

        function transferir() {
            const data = {
                producto_id: document.getElementById('prod_id').value,
                origen: document.getElementById('origen').value,
                destino: document.getElementById('destino').value,
                cantidad: document.getElementById('cantidad').value
            };
            if(data.origen === data.destino) return alert('El origen y el destino no pueden ser iguales.');

            fetch('index.php?route=almacenes/transferir', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            }).then(r => r.json()).then(res => { 
                if(res.status === 'success') {
                    alert('Transferencia realizada correctamente');
                    window.location.reload();
                } else {
                    alert('Error: Verifica que haya stock suficiente.');
                }
            });
        }
    </script>
</body>
</html>