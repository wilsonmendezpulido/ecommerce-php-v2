<?php

class Producto
{

    protected $id;
    protected $nombre;
    protected $descripcion;
    protected $precio;
    protected $stock;

    public function __construct($id, $nombre, $descripcion, $precio, $stock)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function mostrarDetalle()
    {
        return "Producto: {$this->nombre} - Precio: {$this->precio}";
    }
}
