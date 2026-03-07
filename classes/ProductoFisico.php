<?php

require_once "Producto.php";

class ProductoFisico extends Producto
{

    private $peso;
    private $dimensiones;

    public function __construct($id, $nombre, $descripcion, $precio, $stock, $peso, $dimensiones)
    {

        parent::__construct($id, $nombre, $descripcion, $precio, $stock);

        $this->peso = $peso;
        $this->dimensiones = $dimensiones;
    }

    public function mostrarDetalle()
    {

        return parent::mostrarDetalle() .
            " | Peso: {$this->peso}kg | Dimensiones: {$this->dimensiones}";
    }
}
