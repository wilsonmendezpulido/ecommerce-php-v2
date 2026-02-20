<?php

abstract class Producto {
    protected $id;
    protected $nombre;
    protected $descripcion;
    protected $precio;
    protected $stock;

    public function __construct($id, $nombre, $descripcion, $precio, $stock) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getPrecio() { return $this->precio; }

    // Método que será sobrescrito
    abstract public function mostrarDetalle();
}