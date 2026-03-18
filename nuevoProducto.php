<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <h2>Crear un nuevo Producto</h2>
    <div class="container">
       <form action="insertar.php" method="post">
            <label for="">Nombre del producto</label>
            <input type="text" name="nombre" placeholder="Nombre..." require>

               <label for="">Descripcon del producto</label>
            <input type="text" name="descripcion" placeholder="Descripcion..." required>

               <label for="">Precio del producto</label>
            <input type="text" name="precio" placeholder="Precio..." require>

            <input type="submit" class="btn" value ="Guardar" name="guardar">
       </form>
    </div>
    
</body>
</html>