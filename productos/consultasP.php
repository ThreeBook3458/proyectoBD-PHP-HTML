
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
  $codigo_i = $_POST["codigo_i"];

  $sql = "SELECT * FROM productos WHERE codigo_i=$codigo_i";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    echo "<table border=3px solid black><tr><th>codigo_i</th><th>Nombre</th><th>acesor</th><th>codigoB</th><th>N_almacen</th></tr>";
    // Mostrar resultados
    while($row = $result->fetch_assoc()) {
      echo "<tr><td>" . $row["codigo_i"]. "</td><td>" . $row["nombreP"]. "</td><td>" . $row["acesor"]. "</td><td>" . $row["codigoB"]. "</td><td>" . $row["n_almacen"]. "</td></tr>";
    }
    echo "</table>";
  } else {
    echo "0 resultados";
  }
}

$conn->close();
?>