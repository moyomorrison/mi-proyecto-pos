<!-- app/views/ventas/historial.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas - Punto de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .topbar { background: #e9ecef; border-bottom: 2px solid #dee2e6; padding: 5px 15px; }
        .menu-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; color: #495057; text-decoration: none; font-size: 0.8rem; padding: 8px 15px; border-right: 1px solid #ced4da; transition: background 0.2s; }
        .menu-btn:hover { background-color: #dee2e6; color: #000; }
        .menu-btn i { font-size: 1.8rem; margin-bottom: 5px; }
        
        /* ESTILOS PARA IMPRIMIR EN PDF */
        @media print {
            .no-print { display: none !important; }
            body { background-color: white; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>

    <div class="d-flex justify-content-between align-items-center topbar no-print">
        <div class="d-flex align-items-center">
            <i class="bi bi-shop fs-4 me-2 text-primary"></i><strong>MI NEGOCIO POS</strong>
        </div>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-bold"><i class="bi bi-person-circle"></i> <?= $_SESSION['user_name'] ?></span>
            <a href="index.php?route=logout" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Salir</a>
        </div>
    </div>

    <div class="d-flex flex-wrap bg-light border-bottom shadow-sm no-print">
        <a href="index.php?route=dashboard" class="menu-btn"><i class="bi bi-house text-secondary"></i> Inicio</a>
        <a href="index.php?route=ventas" class="menu-btn"><i class="bi bi-cart-plus text-success"></i> Nueva Venta</a>
        <!-- BOTÓN ACTIVO -->
        <a href="index.php?route=ventas/historial" class="menu-btn bg-white border-bottom border-primary border-3 text-primary">
            <i class="bi bi-clock-history text-primary"></i> Historial
        </a>
        <a href="index.php?route=productos" class="menu-btn"><i class="bi bi-box-seam text-secondary"></i> Productos</a>
    </div>

    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-clock-history"></i> Historial de Ventas</h3>
            
            <!-- BOTONES DE EXPORTACIÓN -->
            <div class="no-print">
                <button onclick="window.print()" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Exportar PDF</button>
                <a href="index.php?route=ventas/excel" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Exportar Excel</a>
                <a href="index.php?route=ventas/csv" class="btn btn-info text-white"><i class="bi bi-filetype-csv"></i> Exportar CSV</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>N° Ticket</th>
                            <th>Fecha y Hora</th>
                            <th>Cajero</th>
                            <th>Cliente</th> <!-- NUEVA COLUMNA -->
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($ventas)): ?>
                            <?php foreach($ventas as $v): ?>
                                <tr>
                                    <td>#<?= $v['id'] ?></td>
                                    <td><?= Utilidades::formatearFecha($v['fecha']) ?></td>
                                    <td><?= htmlspecialchars($v['cajero']) ?></td>
                                    <td><?= htmlspecialchars($v['cliente'] ?? 'Consumidor Final') ?></td> <!-- NUEVA COLUMNA -->
                                    <td class="fw-bold text-success"><?= Utilidades::formatearMoneda($v['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No hay ventas registradas.</td></tr> <!-- CAMBIÉ COLSPAN A 5 -->
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>