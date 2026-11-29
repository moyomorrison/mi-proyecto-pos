<?php
require_once __DIR__ . '/../dao/ProductoDAO.php';
require_once __DIR__ . '/../dao/VentaDAO.php';

class VentaController {
    
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit();
        }

        $productoDAO = new ProductoDAO();
        $productos = $productoDAO->obtenerTodos();

        // NUEVO: Traemos los clientes
        require_once __DIR__ . '/../dao/ClienteDAO.php';
        $clienteDAO = new ClienteDAO();
        $clientes = $clienteDAO->obtenerTodos();

        require_once __DIR__ . '/../views/ventas/index.php';
    }

    // Método para guardar la venta que viene de Fetch
    public function procesar() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Sesión no iniciada']);
            exit();
        }

        $json = file_get_contents('php://input');
        $datos = json_decode($json, true);
        header('Content-Type: application/json');

        if ($datos && isset($datos['carrito']) && count($datos['carrito']) > 0) {
            $ventaDAO = new VentaDAO();
            $cliente_id = !empty($datos['cliente_id']) ? $datos['cliente_id'] : null;
            $tipo_pago = $datos['tipo_pago'] ?? 'Contado'; // <-- NUEVO
            
            // Se lo pasamos al DAO
            $resultado = $ventaDAO->registrarVenta($_SESSION['user_id'], $cliente_id, $datos['total'], $datos['carrito'], $tipo_pago);

            if ($resultado) {
                echo json_encode(['status' => 'success', 'message' => 'Venta realizada con éxito']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Error al procesar la venta en la BD']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'El carrito está vacío']);
        }
    }

    // 1. Mostrar la tabla en pantalla
    public function historial() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit();
        }
        $ventaDAO = new VentaDAO();
        $ventas = $ventaDAO->obtenerHistorial();
        require_once __DIR__ . '/../views/ventas/historial.php';
    }

    // 2. Exportar a Excel (Con formato y anchos predefinidos)
    public function exportarExcel() {
        $ventaDAO = new VentaDAO();
        $ventas = $ventaDAO->obtenerHistorial();

        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=Reporte_Ventas.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Agregamos etiquetas HTML y estilos en línea para que Excel los lea
        echo "<html xmlns:x='urn:schemas-microsoft-com:office:excel'>";
        echo "<head>";
        echo "<meta http-equiv='Content-Type' content='text/html; charset=utf-8'>";
        echo "<style>";
        echo "  th { background-color: #0d6efd; color: white; padding: 5px; }";
        echo "  td { padding: 5px; }";
        echo "  .col-fecha { mso-number-format:'\\@'; width: 150px; }"; // Forzar texto y dar ancho
        echo "  .col-cajero { width: 150px; }";
        echo "  .col-total { width: 100px; }";
        echo "</style>";
        echo "</head><body>";

        echo "<h3>Reporte de Ventas - MI NEGOCIO POS</h3>";
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>ID Venta</th>";
        echo "<th class='col-fecha'>Fecha y Hora</th>";
        echo "<th class='col-cajero'>Cajero</th>";
        echo "<th class='col-total'>Total</th>";
        echo "</tr>";
        
        foreach ($ventas as $v) {
            $fecha = date('d/m/Y h:i A', strtotime($v['fecha']));
            echo "<tr>";
            echo "<td align='center'>" . $v['id'] . "</td>";
            echo "<td class='col-fecha'>" . $fecha . "</td>";
            echo "<td class='col-cajero'>" . $v['cajero'] . "</td>";
            echo "<td class='col-total'>$" . number_format($v['total'], 2) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</body></html>";
        exit();
    }

    // 3. Exportar a CSV
    public function exportarCSV() {
        $ventaDAO = new VentaDAO();
        $ventas = $ventaDAO->obtenerHistorial();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Reporte_Ventas.csv');
        
        $output = fopen('php://output', 'w');
        // Escribir los encabezados
        fputcsv($output, array('ID Venta', 'Fecha', 'Cajero', 'Total'));
        
        // Escribir los datos
        foreach ($ventas as $v) {
            fputcsv($output, array($v['id'], $v['fecha'], $v['cajero'], $v['total']));
        }
        fclose($output);
        exit();
    }
}
?>