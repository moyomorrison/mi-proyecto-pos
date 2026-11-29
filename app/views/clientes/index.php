<!-- app/views/clientes/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - POS</title>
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
        <a href="index.php?route=productos" class="menu-btn"><i class="bi bi-box-seam text-secondary"></i> Productos</a>
        <a href="index.php?route=categorias" class="menu-btn"><i class="bi bi-tags text-secondary"></i> Categorías</a>
        <!-- BOTÓN ACTIVO -->
        <a href="index.php?route=clientes" class="menu-btn bg-white border-bottom border-primary border-3 text-primary">
            <i class="bi bi-people text-primary"></i> Clientes
        </a>
    </div>

    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-people"></i> Directorio de Clientes</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCliente">
                <i class="bi bi-person-plus"></i> Nuevo Cliente
            </button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Saldo</th><th class="text-center">Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($clientes as $c): ?>
                        <tr>
                            <td><?= $c->getId() ?></td>
                            <td><?= htmlspecialchars($c->getNombre()) ?></td>
                            <td><?= htmlspecialchars($c->getTelefono()) ?></td>
                            <td><?= htmlspecialchars($c->getEmail()) ?></td>
                            <td class="fw-bold <?= $c->getSaldo() > 0 ? 'text-danger' : 'text-success' ?>">
                                $<?= number_format($c->getSaldo(), 2) ?>
                            </td>
                            <td class="text-center">
                                <!-- Botón para abonar (solo si tiene deuda) -->
                                <?php if($c->getSaldo() > 0): ?>
                                    <button class="btn btn-sm btn-success" onclick="abrirModalPago(<?= $c->getId() ?>, <?= $c->getSaldo() ?>, '<?= addslashes($c->getNombre()) ?>')"><i class="bi bi-cash"></i></button>
                                <?php endif; ?>
                                <button class="btn btn-sm btn-danger" onclick="eliminarCliente(<?= $c->getId() ?>)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL PARA NUEVO CLIENTE -->
    <div class="modal fade" id="modalCliente" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-person-plus"></i> Registrar Nuevo Cliente</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formCliente">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo / Empresa</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarCliente()">Guardar Cliente</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Pago -->
    <div class="modal fade" id="modalPago" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-cash-coin"></i> Abonar a Deuda</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="pago_id">
                    <p>Cliente: <strong id="pago_nombre"></strong></p>
                    <p>Deuda actual: <strong class="text-danger" id="pago_deuda"></strong></p>
                    <div class="mb-3">
                        <label>Monto a pagar:</label>
                        <input type="number" step="0.01" id="pago_monto" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" onclick="procesarPago()">Registrar Pago</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function guardarCliente() {
            const data = {
                nombre: document.getElementById('nombre').value,
                telefono: document.getElementById('telefono').value,
                email: document.getElementById('email').value,
                direccion: document.getElementById('direccion').value
            };
            fetch('index.php?route=clientes/guardar', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            }).then(r => r.json()).then(res => { 
                if(res.status === 'success') window.location.reload(); 
                else alert('Error al guardar');
            });
        }

        function eliminarCliente(id) {
            if(confirm('¿Estás seguro de eliminar este cliente?')) {
                fetch('index.php?route=clientes/eliminar', {
                    method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id})
                }).then(r => r.json()).then(res => { 
                    if(res.status === 'success') window.location.reload(); 
                });
            }
        }

        function abrirModalPago(id, deuda, nombre) {
            document.getElementById('pago_id').value = id;
            document.getElementById('pago_nombre').innerText = nombre;
            document.getElementById('pago_deuda').innerText = '$' + deuda.toFixed(2);
            document.getElementById('pago_monto').value = deuda.toFixed(2); // Sugerimos pagar todo
            var myModal = new bootstrap.Modal(document.getElementById('modalPago'));
            myModal.show();
        }

        function procesarPago() {
            const id = document.getElementById('pago_id').value;
            const monto = document.getElementById('pago_monto').value;
            
            if(monto <= 0) return alert('Ingresa un monto válido');

            fetch('index.php?route=clientes/pagar', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id, monto: monto})
            }).then(r => r.json()).then(res => { 
                if(res.status === 'success') {
                    alert('Pago registrado correctamente');
                    window.location.reload();
                }
            });
        }
    </script>
</body>
</html>