<?php
require_once "Producto.php";

class ProductoFisico extends Producto {

    private $peso;

    public function __construct($id, $nombre, $descripcion, $precio, $stock, $peso) {
        parent::__construct($id, $nombre, $descripcion, $precio, $stock);
        $this->peso = $peso;
    }

    // Sobreescritura
    public function mostrarDetalle() {
        return "Producto Físico: {$this->nombre} - {$this->precio} USD - Peso: {$this->peso}kg";
    }
}