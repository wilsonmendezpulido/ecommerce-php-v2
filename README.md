Plataforma e-Commerce en PHP – Aplicación de Herencia (OOP)

Descripción del Proyecto

Este proyecto implementa una plataforma básica de e-Commerce desarrollada en PHP puro, aplicando los principios fundamentales de la Programación Orientada a Objetos (OOP), especialmente el concepto de herencia.

El sistema permite modelar diferentes tipos de productos y usuarios, extendiendo las funcionalidades de clases base para representar comportamientos específicos dentro de una plataforma de comercio electrónico.

Esta implementación forma parte de una actividad académica enfocada en comprender cómo la herencia permite reutilizar código, generalizar funcionalidades y especializar comportamientos en sistemas de software.

Objetivos del Proyecto

Aplicar el concepto de herencia en programación orientada a objetos.
Extender funcionalidades de clases base como Producto y Usuario.
Modelar una estructura escalable para una plataforma e-Commerce.
Implementar especializaciones de productos y usuarios con comportamientos propios.
Organizar el código de forma modular y reutilizable.

Tecnologías Utilizadas
PHP 8+
JavaScript
AJAX
HTML5
CSS3
XAMPP (Apache + PHP)

Estructura del Proyecto
ecommerce-php-v3
│
├── classes
│   ├── Producto.php
│   ├── ProductoDigital.php
│   ├── ProductoFisico.php
│   ├── Usuario.php
│   ├── Cliente.php
│   └── Administrador.php
│
├── api
│   └── productos.php
│
├── js
│   └── app.js
│
├── index.php
│
└── README.md

Implementación de Herencia
1️-Clase Base: Producto

Representa un producto general dentro de la plataforma.

Atributos principales

id
nombre
descripcion
precio
stock
Métodos
obtener información del producto
modificar atributos
mostrar detalles del producto

2-Clase Derivada: ProductoDigital

Extiende la clase Producto para representar productos descargables.
Atributos adicionales
formatoArchivo
tamañoArchivo
Ejemplo de uso
ebooks
software
cursos digitales

3-Clase Derivada: ProductoFisico
Extiende la clase Producto para representar productos físicos.
Atributos adicionales
peso
dimensiones
Ejemplo de uso
ropa
electrónicos
accesorios

Implementación de Usuarios
Clase Base: Usuario

Representa un usuario general del sistema.

Atributos
id
nombre
correo
contraseña

Clase Cliente
Extiende la clase Usuario.
Funcionalidades adicionales
historial de compras
registro de productos comprados
preferencias del cliente

Clase Administrador
Extiende la clase Usuario.

Funcionalidades adicionales
gestión de inventario
administración de productos
creación de promociones

Funcionamiento del Sistema

El sistema permite:
Crear diferentes tipos de productos
Diferenciar productos digitales y físicos
Gestionar usuarios con distintos roles
Simular operaciones básicas de un e-commerce
Demostrar el uso de herencia en OOP

Instalación del Proyecto
1-Clonar el repositorio
git clone https://github.com/wilsonmendezpulido/ecommerce-php-v3.git
2-Ubicar el proyecto en XAMPP

Copiar la carpeta dentro de:

xampp/htdocs/
Ejecutar el proyecto

Abrir en el navegador:
 
http://localhost/ecommerce-php-v3