
<?php
$servername = "localhost";
$username = "root";
$password = "huerta12";
$dbname = "almacen";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
  die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_empleado = $_POST["id_empleado"];

  $sql = "SELECT * FROM trabajadores WHERE id_empleado=$id_empleado";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    echo "<table border=3px solid black><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Dirección</th></tr>";
    // Mostrar resultados
    while($row = $result->fetch_assoc()) {
      echo "<tr><td>" . $row["id_empleado"]. "</td><td>" . $row["nombre"]. "</td><td>" . $row["telefono"]. "</td><td>" . $row["correo"]. "</td><td>" . $row["direccion"]. "</td></tr>";
    }
    echo "</table>";
  } else {
    echo "0 resultados";
  }
}

$conn->close();
?>