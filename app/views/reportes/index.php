<!-- app/views/reportes/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes - Punto de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .topbar { background: #e9ecef; border-bottom: 2px solid #dee2e6; padding: 5px 15px; }
        .menu-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; color: #495057; text-decoration: none; font-size: 0.8rem; padding: 8px 15px; border-right: 1px solid #ced4da; transition: background 0.2s; }
        .menu-btn:hover { background-color: #dee2e6; color: #000; }
        .menu-btn i { font-size: 1.8rem; margin-bottom: 5px; }
        @media print {
            .no-print { display: none !important; }
            body { background-color: white; }
        }
    </style>
</head>
<body>

    <div class="d-flex justify-content-between align-items-center topbar no-print">
        <div class="d-flex align-items-center"><i class="bi bi-shop fs-4 me-2 text-primary"></i><strong>MI NEGOCIO POS</strong></div>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-bold"><i class="bi bi-person-circle"></i> <?= $_SESSION['user_name'] ?></span>
            <a href="index.php?route=logout" class="btn btn-sm btn-outline-danger">Salir</a>
        </div>
    </div>

    <div class="d-flex flex-wrap bg-light border-bottom shadow-sm no-print">
        <a href="index.php?route=dashboard" class="menu-btn"><i class="bi bi-house text-secondary"></i> Inicio</a>
        <a href="index.php?route=ventas" class="menu-btn"><i class="bi bi-cart-plus text-success"></i> Nueva Venta</a>
        <a href="index.php?route=ventas/historial" class="menu-btn"><i class="bi bi-clock-history text-secondary"></i> Historial</a>
        <!-- BOTÓN ACTIVO -->
        <a href="index.php?route=reportes" class="menu-btn bg-white border-bottom border-danger border-3 text-danger">
            <i class="bi bi-file-earmark-bar-graph text-danger"></i> Reportes
        </a>
        <a href="index.php?route=productos" class="menu-btn"><i class="bi bi-box-seam text-secondary"></i> Productos</a>
    </div>

    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-graph-up-arrow"></i> Reportes de Ventas e Inventario</h3>
            <div class="no-print">
                <button onclick="window.print()" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Exportar PDF</button>
                <a href="index.php?route=reportes/excel" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Exportar Excel</a>
                <a href="index.php?route=reportes/csv" class="btn btn-info text-white"><i class="bi bi-filetype-csv"></i> Exportar CSV</a>
            </div>
        </div>

        <!-- Pestañas de Bootstrap -->
        <ul class="nav nav-tabs mb-3 no-print" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold" id="hoy-tab" data-bs-toggle="tab" data-bs-target="#hoy" type="button" role="tab">Ventas de Hoy</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold text-primary" id="semana-tab" data-bs-toggle="tab" data-bs-target="#semana" type="button" role="tab">Esta Semana</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold text-success" id="mes-tab" data-bs-toggle="tab" data-bs-target="#mes" type="button" role="tab">Este Mes</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold text-danger" id="stock-tab" data-bs-toggle="tab" data-bs-target="#stock" type="button" role="tab">
                    <i class="bi bi-exclamation-triangle"></i> Bajo Stock
                </button>
            </li>
        </ul>

        <!-- Contenido de las Pestañas -->
        <div class="tab-content" id="myTabContent">
            <!-- PESTAÑA HOY -->
            <div class="tab-pane fade show active" id="hoy" role="tabpanel">
                <?php $ventas = $ventasHoy ?? []; $titulo = "Ventas de Hoy"; include __DIR__ . '/tabla_reporte.php'; ?>
            </div>

            <!-- PESTAÑA SEMANA -->
            <div class="tab-pane fade" id="semana" role="tabpanel">
                <?php $ventas = $ventasSemana ?? []; $titulo = "Reporte Semanal"; include __DIR__ . '/tabla_reporte.php'; ?>
            </div>

            <!-- PESTAÑA MES -->
            <div class="tab-pane fade" id="mes" role="tabpanel">
                <?php $ventas = $ventasMes ?? []; $titulo = "Reporte Mensual"; include __DIR__ . '/tabla_reporte.php'; ?>
            </div>

            <!-- PESTAÑA BAJO STOCK -->
            <div class="tab-pane fade" id="stock" role="tabpanel">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-danger">
                                <tr>
                                    <th>Código</th>
                                    <th>Nombre del Producto</th>
                                    <th class="text-center">Existencia Actual</th>
                                    <th class="text-center">Stock Mínimo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($bajoStock)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-success fw-bold">
                                            <i class="bi bi-check-circle fs-4 d-block mb-2"></i> ¡Todo bien! No hay productos con bajo stock.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($bajoStock as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p->getCodigoBarras()) ?></td>
                                        <td><?= htmlspecialchars($p->getNombre()) ?></td>
                                        <td class="text-center text-danger fw-bold"><?= $p->getExistencia() ?></td>
                                        <td class="text-center"><?= $p->getStockMinimo() ?></td>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>