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

  $sql = "SELECT * FROM proveedor WHERE id=$id_empleado";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    echo "<table border=3px solid black><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Empresa</th></tr>";
    // Mostrar resultados
    while($row = $result->fetch_assoc()) {
      echo "<tr><td>" . $row["id"]. "</td><td>" . $row["nombre"]. "</td><td>" . $row["telefono"]. "</td><td>" . $row["correo"]. "</td><td>" . $row["empresa"]. "</td></tr>";
    }
    echo "</table>";
  } else {
    echo "0 resultados";
  }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<style>
        ::placeholder{
                color: rgb(255, 255, 255);
            }
           
            table{
                width: 850px;
                height: 750px;
                margin: 0 auto;
                border: 5px solid rgb(59, 56, 56);
            }
            h1{
                text-align: center;
                font-size: 60px;
                color: white;
            }
            #formulario{
                background: linear-gradient(0deg, rgb(49, 52, 61) 17%, rgb(57, 57, 72) 55%, rgb(45, 45, 53)92%);
                height: 150px;
                color: white;
                border: 10px solid #08f7fe;
            }
            input{
                border-color: #08f7fe;
                border-radius: 25px;
                height: 70px;
                width: 800px;
                font-size: 50px;
                background: linear-gradient(0deg, rgb(49, 52, 61) 17%, rgb(57, 57, 72) 55%, rgb(45, 45, 53)92%);
                color: aliceblue;
    
            }
           
            body {
                 background-color: rgb(0, 124, 128);
               }
            #bot{
                border: none;
                padding: 5px 5px;
                text-decoration: none;
                cursor: pointer;
                transition: transform 0.3s;
            
                outline: none;
                border-radius: 15px;
                box-shadow: 0 0 5px #08f7fe, 0 0 5px #08f7fe, 0 0 10px #08f7fe, 0 0 30px #08f7fe;
            }
            #reset{
                transition: transform 0.3s;
                box-shadow: 0 0 5px #08f7fe, 0 0 5px #08f7fe, 0 0 10px #08f7fe, 0 0 30px #08f7fe;
            }
            input[type=reset]:hover{
                transform: scale(1.1);
            }
            input[type=submit]:hover {
        transform: scale(1.1);
        }
    button{
    width: 250px;
    height: 80px;
    color: white;
    background: linear-gradient(0deg, rgb(49, 52, 61) 17%, rgb(57, 57, 72) 55%, rgb(45, 45, 53)92%);
    border: 5px solid #08f7fe;
    font-size: 30px;
} 
    </style>
<body>

<div id="text">  
  <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">

      <table>
                <tr>
                <td><h1 id="formulario"> Formulario de consultas</h1></td>
            </tr>
            <tr>
                <td> <input type="text" name="id_empleado" placeholder="Id del empleado"></td>
            </tr>
            <tr>
            <td><input type="reset" value="resetear datos" id="reset"></td>
            </tr>
            <tr>
                <td><input type="submit" value="buscar datos" id="bot"></td>
            </tr>
      </table>
  </form>
  <hr border=" 5px solid #08f7fe">
<a href="proveedores.html" target="_self" rel="noopener noreferrer"><button>regresar</button></a>
</div>
  
</body>
</html>