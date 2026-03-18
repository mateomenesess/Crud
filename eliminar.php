<?php
require_once("productoClass.php");

$record = new Producto();

if(isset($_GET['id']) && isset($_GET['req'])){
    $record->setId($_GET['id']);
    $record->eliminar();

    echo "<script> alert('Datos eliminados correctamente');document.location='listadoProductos.php'</script>";

}

?>