<?php
    require_once("productoClass.php");
    $datos = new Producto();
    $todos =$datos->traerTodos();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Listado De Productos</title>
</head>
<body>
    <h2>Listado de productos</h2>
    <table>
        <tr>
            <th>Nombre</th>
            <th>descripcion</th>
            <th>precio</th>
            <th>acciones</th>
        </tr>
        <?php foreach($todos as $key => $prod);?>
        <tr>
            <td><?=$prod['nombre']?></td>
            <td><?=$prod['descripcion']?></td>
            <td><?=$prod['precio']?></td>
            <td>
                <a href="eliminar.php?id=<?php echo $prod['id']?>&req=delete"class="btn-1">Eiminar</a>
                <a href="editar.php?id=<?php echo $prod['id']?>"class="btn-2">Editar</a>
            </td>
        </tr>
    </table>
    <a href="nuevoProducto.php" class="btn-2">Nuevo Producto</a>
</body>
</html>