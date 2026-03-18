<?php

//Boton guardar
if(isset($_POST['guardar'])){
require_once("productoClass.php");

$producto = new Producto();

$producto->setNombre($_POST['nombre']);
$producto->setDescripcion($_POST['descripcion']);
$producto->setPrecio($_POST['precio']);

$producto->insertarDatos();

echo "<script> alert('Datos guardados correctamente');document.location='listadoProductos.php'</script>";
}




?>