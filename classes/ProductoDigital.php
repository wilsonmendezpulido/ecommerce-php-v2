<?php
require_once "Producto.php";

class ProductoDigital extends Producto
{

    private $tamanioArchivo;

    public function __construct($id, $nombre, $descripcion, $precio, $stock, $tamanioArchivo)
    {
        parent::__construct($id, $nombre, $descripcion, $precio, $stock);
        $this->tamanioArchivo = $tamanioArchivo;
    }

    // Sobreescritura
    public function mostrarDetalle()
    {
        return "Producto Digital: {$this->nombre} - {$this->precio} USD - Tamaño: {$this->tamanioArchivo}MB";
    }
}
