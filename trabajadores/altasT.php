<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // recolecta valores de controles de formulario


  $nom = $_POST['nombre'];
  $tel = $_POST['telefono'];
  $cor = $_POST['correos'];
  $dir = $_POST['direccion'];
  $id  = $_POST['id_empleado'];

  $servername = "localhost";
  $username = "root";
  $password = "huerta12";
  $dbname = "almacen";
  // Crea conexion
  $conn = new mysqli($servername, $username, $password, $dbname);
 // Check conexion
  if ($conn->connect_error) {
      die("conexion fallida: " . $conn->connect_error);
  }
  $sql = " INSERT INTO trabajadores ( nombre , telefono ,correo ,direccion , id_empleado ) VALUES ('$nom',' $tel','$cor','$dir','$id');"; 

  if ($conn->query($sql) === TRUE) {
         echo "Registro Insertado exitosamente";
  } else {
         echo "Error actualizando el registro: " . $conn->error;
    }
  $conn->close();
}
?>

