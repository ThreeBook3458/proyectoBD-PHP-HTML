<?php
$servername="localhost";
$database="almacen";
$username="root";
$password="huerta12";
$conexion= new mysqli($servername,$username,$password,$database);
if($conexion->connect_error){
    die("Conexión fallida: ".$conexion-> connect_error);
}echo "conexion exitosa <br>";
$codigo=$_POST['codi'];
$query= "DELETE from destinatario where codigo_i='$codigo'; ";
if($conexion-> query($query)=== TRUE){
    echo "los datos se borraror con exito";
}else{
    echo "error en insert datos".$conexion->error;
} 
$conexion->close();

?>