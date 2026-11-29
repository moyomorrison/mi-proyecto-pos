<?php
// app/helpers/Utilidades.php

class Utilidades {
    
    /**
     * Formatea un número como moneda (Ej: 1500 -> $1,500.00)
     */
    public static function formatearMoneda($monto) {
        return '$' . number_format($monto, 2, '.', ',');
    }

    /**
     * Limpia un texto para evitar inyecciones XSS (HTML malicioso)
     */
    public static function limpiarTexto($texto) {
        return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
    }

    /**
     * Redirecciona a una ruta interna y detiene la ejecución
     */
    public static function redireccionar($ruta) {
        header("Location: " . $ruta);
        exit();
    }

    /**
     * Genera un texto corto para fechas (Ej: 2023-10-25 14:30:00 -> 25/10/2023 02:30 PM)
     */
    public static function formatearFecha($fecha) {
        if (!$fecha) return '';
        return date('d/m/Y h:i A', strtotime($fecha));
    }
}
?>