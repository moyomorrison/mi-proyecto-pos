<?php
require_once __DIR__ . '/../dao/VentaDAO.php';

class ReporteController {
    
    // 1. Mostrar la vista con los 3 reportes
    public function index() {
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?route=login"); exit(); }
        
        $ventaDAO = new VentaDAO();
        
        $ventasHoy = $ventaDAO->obtenerVentasPorPeriodo('hoy');
        $ventasSemana = $ventaDAO->obtenerVentasPorPeriodo('semana');
        $ventasMes = $ventaDAO->obtenerVentasPorPeriodo('mes');

        require_once __DIR__ . '/../views/reportes/index.php';
    }

    // 2. Exportar a Excel (Recibe el periodo por la URL: ?periodo=hoy)
    public function exportarExcel() {
        $periodo = $_GET['periodo'] ?? 'hoy';
        $ventaDAO = new VentaDAO();
        $ventas = $ventaDAO->obtenerVentasPorPeriodo($periodo);

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=Reporte_Ventas_" . strtoupper($periodo) . ".xls");
        
        echo "<html xmlns:x='urn:schemas-microsoft-com:office:excel'>";
        echo "<head><meta http-equiv='Content-Type' content='text/html; charset=utf-8'></head><body>";
        echo "<h3>Reporte de Ventas - " . strtoupper($periodo) . "</h3>";
        echo "<table border='1'><tr><th>N° Ticket</th><th>Fecha</th><th>Cajero</th><th>Cliente</th><th>Total</th></tr>";
        
        foreach ($ventas as $v) {
            echo "<tr>";
            echo "<td>" . $v['id'] . "</td>";
            echo "<td>" . $v['fecha'] . "</td>";
            echo "<td>" . $v['cajero'] . "</td>";
            echo "<td>" . ($v['cliente'] ?? 'Consumidor Final') . "</td>";
            echo "<td>$" . number_format($v['total'], 2) . "</td>";
            echo "</tr>";
        }
        echo "</table></body></html>";
        exit();
    }

    // 3. Exportar a CSV
    public function exportarCSV() {
        $periodo = $_GET['periodo'] ?? 'hoy';
        $ventaDAO = new VentaDAO();
        $ventas = $ventaDAO->obtenerVentasPorPeriodo($periodo);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Reporte_Ventas_' . strtoupper($periodo) . '.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, array('N Ticket', 'Fecha', 'Cajero', 'Cliente', 'Total'));
        
        foreach ($ventas as $v) {
            fputcsv($output, array($v['id'], $v['fecha'], $v['cajero'], $v['cliente'] ?? 'Consumidor Final', $v['total']));
        }
        fclose($output);
        exit();
    }
}
?>