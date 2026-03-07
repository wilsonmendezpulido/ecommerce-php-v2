<?php

require_once "Usuario.php";

class Administrador extends Usuario
{

    public function gestionarInventario($producto, $nuevoStock)
    {
        $producto->stock = $nuevoStock;
    }

    public function crearPromocion($producto, $descuento)
    {
        return $producto->getPrecio() - ($producto->getPrecio() * $descuento);
    }
}
