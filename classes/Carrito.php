<?php

class Carrito {

    private $productos = [];
    private $total = 0;

    // Sobrecarga simulada
    public function agregarProducto() {

        $args = func_get_args();

        // Caso 1: Objeto Producto
        if (count($args) == 1 && $args[0] instanceof Producto) {
            $producto = $args[0];
        }
        // Caso 2: ID, nombre, precio
        elseif (count($args) == 3) {
            $producto = new class($args[0], $args[1], "", $args[2], 1) extends Producto {
                public function mostrarDetalle() {
                    return "Producto rápido: {$this->nombre}";
                }
            };
        }
        else {
            return "Parámetros inválidos";
        }

        $this->productos[] = $producto;
        $this->total += $producto->getPrecio();
    }

    public function calcularTotal() {
        return $this->total;
    }

    public function mostrarCarrito() {
        foreach ($this->productos as $p) {
            echo $p->mostrarDetalle() . "<br>";
        }
        echo "Total: " . $this->total . " USD";
    }
}