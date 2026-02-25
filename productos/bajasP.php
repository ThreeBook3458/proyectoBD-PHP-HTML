<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // recolecta valores de controles de formulario
  $ci = $_POST['codigo_i'];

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
  $sql = "DELETE FROM productos WHERE codigo_i = '$ci' ";
  if ($conn->query($sql) === TRUE) {
         echo "Registro Borrado exitosamente";
  } else {
         echo "Error actualizando el registro: " . $conn->error;
    }
  $conn->close();
}
?>