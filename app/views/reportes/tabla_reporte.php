<?php 
$ventas = $ventas ?? $ventasHoy; // Si no se pasa variable, usa las de hoy
$titulo = $titulo ?? "Reporte del Día";
$sumaTotal = 0;
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><?= $titulo ?> (<?= count($ventas) ?> tickets)</h5>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
            <!-- Mandamos el parámetro ?periodo= en la URL -->
            <a href="index.php?route=reportes/excel&periodo=<?= basename($_SERVER['REQUEST_URI']) == 'reportes' ? 'hoy' : '' ?>" class="btn btn-sm btn-success d-none d-md-inline">Excel</a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>N° Ticket</th>
                    <th>Fecha y Hora</th>
                    <th>Cajero</th>
                    <th>Cliente</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($ventas)): ?>
                    <?php foreach($ventas as $v): ?>
                        <?php $sumaTotal += $v['total']; ?>
                        <tr>
                            <td>#<?= $v['id'] ?></td>
                            <td><?= date('d/m/Y h:i A', strtotime($v['fecha'])) ?></td>
                            <td><?= htmlspecialchars($v['cajero']) ?></td>
                            <td><?= htmlspecialchars($v['cliente'] ?? 'Consumidor Final') ?></td>
                            <td class="fw-bold text-success">$<?= number_format($v['total'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No hay ventas registradas en este periodo.</td></tr>
                <?php endif; ?>
            </tbody>
            <tfoot class="table-dark">
                <tr>
                    <td colspan="4" class="text-end fw-bold">TOTAL DEL PERIODO:</td>
                    <td class="fw-bold fs-5">$<?= number_format($sumaTotal, 2) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>