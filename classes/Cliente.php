<?php

require_once "Usuario.php";

class Cliente extends Usuario
{

    private $historialCompras = [];

    public function agregarCompra($producto)
    {
        $this->historialCompras[] = $producto;
    }

    public function verHistorial()
    {
        return $this->historialCompras;
    }
}
