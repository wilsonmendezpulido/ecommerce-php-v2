<?php

require_once "../classes/ProductoDigital.php";
require_once "../classes/ProductoFisico.php";
require_once "../classes/Cliente.php";
require_once "../classes/Administrador.php";

$producto1 = new ProductoDigital(
    1,
    "Curso PHP",
    "Curso completo de PHP",
    50,
    100,
    "mp4",
    1200
);

$producto2 = new ProductoFisico(
    2,
    "Laptop Gamer",
    "Laptop alto rendimiento",
    1500,
    10,
    2.5,
    "35x25x3"
);

echo $producto1->mostrarDetalle();
echo "<br>";
echo $producto2->mostrarDetalle();

$cliente = new Cliente(1, "Wilson", "wilson@email.com", "123");

$cliente->agregarCompra($producto1);

print_r($cliente->verHistorial());
