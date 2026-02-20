<?php

require_once "../classes/ProductoDigital.php";
require_once "../classes/ProductoFisico.php";
require_once "../classes/Carrito.php";

$digital = new ProductoDigital(1, "Curso PHP", "Curso online", 50, 100, 500);
$fisico = new ProductoFisico(2, "Laptop", "Laptop gamer", 1000, 10, 2.5);

$carrito = new Carrito();

// Polimorfismo: ambos tratados como Producto
$carrito->agregarProducto($digital);
$carrito->agregarProducto($fisico);

// Sobrecarga simulada
$carrito->agregarProducto(3, "Mouse", 25);

$carrito->mostrarCarrito();