<?php
class Producto {
    private $id;
    private $codigo_barras;
    private $nombre;
    private $categoria_id;
    private $proveedor_id;
    private $precio_compra;
    private $precio_venta;
    private $existencia;
    private $stock_minimo;

    public function __construct($datos = []) {
        $this->id = $datos['id'] ?? null;
        $this->codigo_barras = $datos['codigo_barras'] ?? 'S/N';
        $this->nombre = $datos['nombre'] ?? '';
        $this->categoria_id = $datos['categoria_id'] ?? null;
        $this->proveedor_id = $datos['proveedor_id'] ?? null;
        $this->precio_compra = $datos['precio_compra'] ?? 0.00;
        $this->precio_venta = $datos['precio_venta'] ?? 0.00;
        $this->existencia = $datos['existencia'] ?? 0.00;
        $this->stock_minimo = $datos['stock_minimo'] ?? 5.00;
        
        $this->categoria_nombre = $datos['categoria_nombre'] ?? 'Sin categoría';
        $this->proveedor_nombre = $datos['proveedor_nombre'] ?? 'Sin proveedor';
    }

    public function getId() { return $this->id; }
    public function getCodigoBarras() { return $this->codigo_barras; }
    public function getNombre() { return $this->nombre; }
    public function getCategoriaId() { return $this->categoria_id; }
    public function getProveedorId() { return $this->proveedor_id; }
    public function getPrecioCompra() { return $this->precio_compra; }
    public function getPrecioVenta() { return $this->precio_venta; }
    public function getExistencia() { return $this->existencia; }
    public function getStockMinimo() { return $this->stock_minimo; }
}
?>