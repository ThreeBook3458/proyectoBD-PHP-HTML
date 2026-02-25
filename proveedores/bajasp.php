<?php
$servername="localhost";
$database="almacen";
$username="root";
$password="huerta12";
$conexion= new mysqli($servername,$username,$password,$database);
if($conexion->connect_error){
    die("Conexión fallida: ".$conexion-> connect_error);
}echo "conexion exitosa <br>";
$id=$_POST['id'];
$query= "DELETE from proveedor where id='$id'; ";
if($conexion-> query($query)=== TRUE){
    echo "los datos se borraror con exito";
}else{
    echo "error en insert datos".$conexion->error;
} 
$conexion->close();
print("<a href='bajas.html' target='_self' rel='noopener noreferrer'><button>regresar</button></a>")
?>