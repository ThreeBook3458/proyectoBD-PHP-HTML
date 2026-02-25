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
    $empresa=$_POST['emp'];
    $correo=$_POST['cor'];
    $telofono=$_POST['tel'];
    $id=$_POST['id'];
    $query= "INSERT INTO proveedor (nombre,empresa,correo,telefono,id) VALUES ('$nom','$empresa','$correo','$telofono','$id');";
    if($conexion-> query($query)=== TRUE){
        echo "los datos se guaradron con exito";
    }else{
        echo "error en insert datos".$conexion->error;
    } 
    $conexion->close();
    print("<a href='altas.html' target='_self' rel='noopener noreferrer'><button>regresar</button></a>");
    print("
    
    
    ");
?>