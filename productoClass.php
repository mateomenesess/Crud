<?php

require_once("database.php");

class Producto{

private $id;
private $nombre;
private $descripcion;
private $precio;

protected $conn;

public function __construct($id=0,$nombre="",$descripcion="",$precio=""){
    $this->id = $id;
    $this->nombre = $nombre;
    $this->descripcion = $descripcion;
    $this->precio = $precio;

    // CONEXION
    
    $this->conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PWD);

    $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}

// SETTERS

public function setId($id){
    $this->id = $id;
}

public function setNombre($nombre){
    $this->nombre = $nombre;
}

public function setDescripcion($descripcion){
    $this->descripcion = $descripcion;
}

public function setPrecio($precio){
    $this->precio = $precio;
}

// GETTERS

public function getId(){
    return $this->id;
}

public function getNombre(){
    return $this->nombre;
}

public function getDescripcion(){
    return $this->descripcion;
}

public function getPrecio(){
    return $this->precio;
}

// INSERTAR

public function insertarDatos(){
    try{
        $stm = $this->conn->prepare("INSERT INTO productos (nombre, descripcion, precio) VALUES (?,?,?)");
        $stm->execute([$this->nombre,$this->descripcion,$this->precio]);
    }catch(Exception $e){
        return $e->getMessage();
    }
}

// TRAER TODOS

public function traerTodos(){
    try{
        $stm = $this->conn->prepare("SELECT * FROM productos");
        $stm->execute();
        return $stm->fetchAll();
    }catch(Exception $e){
        return $e->getMessage();
    }
}

// TRAER UNO

public function traerUno(){
    try{
        $stm = $this->conn->prepare("SELECT * FROM productos WHERE id=?");
        $stm->execute([$this->id]);
        return $stm->fetch();
    }catch(Exception $e){
        return $e->getMessage();
    }
}

// ACTUALIZAR

public function actualizar(){
    try{
        $stm = $this->conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=? WHERE id=?");
        $stm->execute([$this->nombre,$this->descripcion,$this->precio,$this->id]);
    }catch(Exception $e){
        return $e->getMessage();
    }
}

// ELIMINAR

public function eliminar(){
    try{
        $stm = $this->conn->prepare("DELETE FROM productos WHERE id=?");
        $stm->execute([$this->id]);
    }catch(Exception $e){
        return $e->getMessage();
    }
}

}
?>