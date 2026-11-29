<!-- app/views/productos/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Punto de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .topbar { background: #e9ecef; border-bottom: 2px solid #dee2e6; padding: 5px 15px; }
        .menu-btn {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            color: #495057; text-decoration: none; font-size: 0.8rem; padding: 8px 15px;
            border-right: 1px solid #ced4da; transition: background 0.2s;
        }
        .menu-btn:hover { background-color: #dee2e6; color: #000; }
        .menu-btn i { font-size: 1.8rem; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="d-flex justify-content-between align-items-center topbar">
        <div class="d-flex align-items-center">
            <i class="bi bi-shop fs-4 me-2 text-primary"></i>
            <strong>MI NEGOCIO POS</strong>
        </div>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-bold"><i class="bi bi-person-circle"></i> <?= $_SESSION['user_name'] ?></span>
            <a href="index.php?route=logout" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Salir</a>
        </div>
    </div>

    <div class="d-flex flex-wrap bg-light border-bottom shadow-sm">
        <a href="index.php?route=dashboard" class="menu-btn"><i class="bi bi-house text-secondary"></i> Inicio</a>
        <a href="index.php?route=productos" class="menu-btn bg-white border-bottom border-primary border-3 text-primary"><i class="bi bi-box-seam text-primary"></i> Productos</a>
        <a href="index.php?route=categorias" class="menu-btn"><i class="bi bi-tags text-secondary"></i> Categorías</a>
        <a href="index.php?route=clientes" class="menu-btn"><i class="bi bi-people text-secondary"></i> Clientes</a>
    </div>

    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-box-seam"></i> Lista de Productos</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProducto" onclick="limpiarFormulario()">
                <i class="bi bi-plus-circle"></i> Nuevo Producto
            </button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Nombre / Descripción</th> <!-- COLUMNA RECUPERADA -->
                                <th>Categoría</th>
                                <th>Precio Venta</th>
                                <th>Existencia</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($productos)): ?>
                                <?php foreach($productos as $prod): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($prod->getCodigoBarras()) ?></td>
                                        <td><?= Utilidades::limpiarTexto($prod->getNombre()) ?></td>
                                        <td><?= htmlspecialchars($prod->categoria_nombre) ?></td>
                                        <td class="fw-bold text-success"><?= Utilidades::formatearMoneda($prod->getPrecioVenta()) ?></td>
                                        <td>
                                            <span class="badge <?= $prod->getExistencia() > 5 ? 'bg-success' : 'bg-danger' ?>">
                                                <?= $prod->getExistencia() ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning" title="Editar" onclick="abrirModalEditar(<?= $prod->getId() ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" title="Eliminar" onclick="eliminarProducto(<?= $prod->getId() ?>)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">No hay productos registrados.</td></tr> <!-- COLSPAN ACTUALIZADO A 6 -->
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL (Reutilizado para Crear y Editar) -->
    <div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle"><i class="bi bi-box-seam"></i> Registrar Nuevo Producto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formProducto">
                        <!-- Campo oculto para saber si es Editar o Nuevo -->
                        <input type="hidden" id="producto_id">
                        
                        <!-- Selector de Categoría -->
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select class="form-select" id="categoria_id" required>
                                <option value="">Seleccione una categoría</option>
                                <?php foreach($categorias as $cat): ?>
                                    <option value="<?= $cat->getId() ?>"><?= htmlspecialchars($cat->getNombre()) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Selector de Proveedor -->
                        <div class="mb-3">
                            <label class="form-label">Proveedor (Opcional)</label>
                            <select class="form-select" id="proveedor_id">
                                <option value="">Seleccione un proveedor...</option>
                                <?php foreach($proveedores as $prov): ?>
                                    <option value="<?= $prov->getId() ?>"><?= htmlspecialchars($prov->getNombre()) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Código de Barras</label>
                            <input type="text" class="form-control" id="codigo" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre / Descripción</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Precio Compra</label>
                                <input type="number" step="0.01" class="form-control" id="precio_compra" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Precio Venta</label>
                                <input type="number" step="0.01" class="form-control" id="precio_venta" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Existencia</label>
                            <input type="number" step="0.01" class="form-control" id="existencia" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarOActualizar()"><i class="bi bi-save"></i> Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // 1. Preparar formulario para NUEVO (Corregido)
    function limpiarFormulario() {
        document.getElementById('producto_id').value = '';
        document.getElementById('categoria_id').value = '';
        document.getElementById('proveedor_id').value = '';
        document.getElementById('codigo').value = '';
        document.getElementById('nombre').value = '';
        document.getElementById('precio_compra').value = '0.00';
        document.getElementById('precio_venta').value = '';
        document.getElementById('existencia').value = '1';
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-box-seam"></i> Registrar Nuevo Producto';
    }

    // 2. Cargar datos para EDITAR (Corregido)
    function abrirModalEditar(id) {
        fetch('index.php?route=productos/obtener&id=' + id)
        .then(response => response.json())
        .then(data => {
            if(data.error) {
                alert('Producto no encontrado');
                return;
            }
            // Llenamos los campos
            document.getElementById('producto_id').value = data.id;
            document.getElementById('categoria_id').value = data.categoria_id; // ASIGNADO CORRECTAMENTE AQUÍ
            document.getElementById('proveedor_id').value = data.proveedor_id || '';
            document.getElementById('codigo').value = data.codigo_barras;
            document.getElementById('nombre').value = data.nombre;
            document.getElementById('precio_compra').value = data.precio_compra;
            document.getElementById('precio_venta').value = data.precio_venta;
            document.getElementById('existencia').value = data.existencia;
            
            // Cambiamos el título
            document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Producto';
            
            // Abrimos el modal manualmente
            var myModal = new bootstrap.Modal(document.getElementById('modalProducto'));
            myModal.show();
        })
        .catch(error => console.error('Error:', error));
    }

    // 3. Decidir si guardar (POST normal) o actualizar (PUT)
    function guardarOActualizar() {
        const id = document.getElementById('producto_id').value;
        
        const data = {
            id: id,
            codigo_barras: document.getElementById('codigo').value,
            nombre: document.getElementById('nombre').value,
            categoria_id: document.getElementById('categoria_id').value,
            proveedor_id: document.getElementById('proveedor_id').value, // <-- NUEVO
            precio_compra: document.getElementById('precio_compra').value,
            precio_venta: document.getElementById('precio_venta').value,
            existencia: document.getElementById('existencia').value
        };

        const url = id === '' ? 'index.php?route=productos/guardar' : 'index.php?route=productos/actualizar';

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
                alert('Ocurrió un error');
            }
        });
    }

    // 4. Eliminar
    function eliminarProducto(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este producto?')) {
            fetch('index.php?route=productos/eliminar', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') window.location.reload();
            });
        }
    }
    </script>
</body>
</html>