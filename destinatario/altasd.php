<?php
    $servername="localhost";
    $database="almacen";
    $username="root";
    $password="huerta12";
    $conexion= new mysqli($servername,$username,$password,$database);
    if($conexion->connect_error){
        die("Conexión fallida: ".$conexion-> connect_error);
    }echo "conexion exitosa <br>";
    $nom=$_POST['nom'];
    $direccion=$_POST['dire'];
    $cp=$_POST['cp'];
    $telofono=$_POST['tel'];
    $codigo=$_POST['codi'];
    $query= "INSERT INTO destinatario (nombre,direccion,cp,telefono,codigo_i) VALUES ('$nom','$direccion','$cp','$telofono','$codigo');";
    if($conexion-> query($query)=== TRUE){
        echo "los datos se guaradron con exito";
    }else{
        echo "error en insert datos".$conexion->error;
    } 
    $conexion->close();
    
?>