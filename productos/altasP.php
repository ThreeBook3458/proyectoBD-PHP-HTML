<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // recolecta valores de controles de formulario


  $nom = $_POST['nombre'];
  $ace = $_POST['acesor'];
  $cod = $_POST['codigoB'];
  $N_al = $_POST['N_almacen'];
  $cod_i = $_POST['codigo_i'];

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
  $sql = " INSERT INTO productos ( nombreP , acesor , codigoB ,n_almacen , codigo_i ) VALUES ('$nom',' $ace', '$cod','$N_al','$cod_i');"; 

  if ($conn->query($sql) === TRUE) {
         echo "Registro Insertado exitosamente";
  } else {
         echo "Error actualizando el registro: " . $conn->error;
    }
  $conn->close();
}
?>