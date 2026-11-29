<!-- app/views/entradas/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Entrada de Mercancía - POS</title>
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
        <!-- BOTÓN ACTIVO -->
        <a href="index.php?route=entradas" class="menu-btn bg-white border-bottom border-warning border-3 text-warning">
            <i class="bi bi-box-arrow-in-down text-warning"></i> Entradas
        </a>
        <a href="index.php?route=productos" class="menu-btn"><i class="bi bi-box-seam text-secondary"></i> Productos</a>
    </div>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="bi bi-box-arrow-in-down"></i> Registrar Entrada de Mercancía</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Producto a abastecer:</label>
                            <select class="form-select" id="producto_id">
                                <option value="">Seleccione un producto...</option>
                                <?php foreach($productos as $prod): ?>
                                    <option value="<?= $prod->getId() ?>">
                                        <?= htmlspecialchars($prod->getNombre()) ?> (Stock actual: <?= $prod->getExistencia() ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Cantidad a ingresar:</label>
                            <input type="number" class="form-control form-control-lg" id="cantidad" min="1" value="1">
                        </div>
                        <button class="btn btn-warning btn-lg w-100 text-dark fw-bold" onclick="guardarEntrada()">
                            <i class="bi bi-plus-circle"></i> Sumar al Inventario
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function guardarEntrada() {
            const prodId = document.getElementById('producto_id').value;
            const cantidad = document.getElementById('cantidad').value;

            if (prodId === '' || cantidad <= 0) return alert('Selecciona un producto y una cantidad válida');

            fetch('index.php?route=entradas/guardar', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ producto_id: prodId, cantidad: cantidad })
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    alert('¡Stock actualizado correctamente!');
                    window.location.reload();
                } else {
                    alert('Error al actualizar el stock');
                }
            });
        }
    </script>
</body>
</html>