<?php
require_once("productoClass.php");
$prod = new Producto();

// Validar que el ID exista antes de hacer nada
if(isset($_GET['id'])) {
    $prod->setId($_GET['id']);
    $record = $prod->traerUno();
    
    // Solo asignamos si $record tiene datos
    if ($record && count($record) > 0) {
        $val = $record;
    } else {
        die("Producto no encontrado.");
    }
} else {
    // Si no hay ID en la URL, redirige o avisa al usuario
    die("Error: ID no especificado.");
}

// Resto de tu lógica para actualizar...
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Editar producto</h2>
    <div class="container">
        <form action="editar.php" method="post">
            
            <input type="hidden" name="id" value="<?php echo $val['id'] ?>">

            <label>Nombre del producto</label>
            <input type="text" name="nombre" required value="<?php echo $val['nombre'] ?>">

            <label>Descripción del producto</label>
            <input type="text" name="descripcion" required value="<?php echo $val['descripcion'] ?>">

            <label>Precio del producto</label>
            <input type="text" name="precio" required value="<?php echo $val['precio'] ?>">

            <input type="submit" class="btn" value="Actualizar" name="actualizar">
        </form>
    </div>
</body>
</html>