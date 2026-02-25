
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // recolecta valores de controles de formulario
  $ide = $_POST['id_empleado'];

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
  $sql = "DELETE FROM trabajadores WHERE id_empleado = '$ide' ";
  if ($conn->query($sql) === TRUE) {
         echo "Registro Borrado exitosamente";
  } else {
         echo "Error actualizando el registro: " . $conn->error;
    }
  $conn->close();
}
?>