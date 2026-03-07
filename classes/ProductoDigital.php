<?php

require_once "Producto.php";

class ProductoDigital extends Producto
{

    private $formatoArchivo;
    private $tamanoArchivo;

    public function __construct($id, $nombre, $descripcion, $precio, $stock, $formatoArchivo, $tamanoArchivo)
    {

        parent::__construct($id, $nombre, $descripcion, $precio, $stock);

        $this->formatoArchivo = $formatoArchivo;
        $this->tamanoArchivo = $tamanoArchivo;
    }

    public function mostrarDetalle()
    {

        return parent::mostrarDetalle() .
            " | Formato: {$this->formatoArchivo} | Tamaño: {$this->tamanoArchivo}MB";
    }
}
