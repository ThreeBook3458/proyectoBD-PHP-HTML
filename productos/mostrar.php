<html>
    <style>
         body{
                background-color: rgb(173, 203, 232);
            font-family:'roboto',sans-serif;
        }
        ::placeholder{
                color: black;
            }
            table{
                width: 700px;
                height: 250px;
                margin: 0 auto;
                border: 5px solid rgb(88, 82, 82);
            }
            h1{
                text-align: center;
                font-size: 60px;
                color: black;
            }
            input{
                border-color: rgb(88, 82, 82);
                border-radius: 25px;
                height: 70px;
                width: 800px;
                font-size: 50px;
                background: linear-gradient(0deg,rgb(210, 166, 166) 17%, rgb(175, 138, 138) 55% ,rgb(171, 135, 135)92%);
                color: black;
    
            }
        button{
    width: 250px;
    height: 80px;
    color: black;
    background: linear-gradient(0deg, rgb(210, 166, 166) 17%, rgb(175, 138, 138) 55% ,rgb(171, 135, 135)92%);
    border: 5px solid rgb(88, 82, 82);
    font-size: 30px;
}
    </style>
    <body>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
        <h1>Mostrar informacion de la tabla productos</h1>
        <center><input type="submit" value="mostrar datos"></center>
    </form>
    </body>
</html>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // recolecta valores de controles de formulario
  $servername="localhost";
$username="root";
  $pass="huerta12";
// $pass="123";
  $database="almacen";
  $conexion=new mysqli($servername, $username, $pass, $database);
  if ($conexion->connect_error) {
      die("conexion fallida: " . $conexion->connect_error);
  }
  $sql = "SELECT * FROM productos";
  $result = $conexion->query($sql);
  if($result->num_rows>0)
                {
                    echo "<table border=1 width=50%>";
                    echo "<tr> <th>NOMBRE</th> <th>ACESOR</th><th>CODIGO DE BARRAS</th> <th>ALMACEN</th> <th>CODIGO_I</th> </tr>";
                    while($row = $result->fetch_assoc())
                    {
                    echo "<tr><td>".$row["nombreP"]."</td><td>".$row["acesor"]."</td> <td>".$row["codigoB"]."</td> <td>".$row["n_almacen"]."</td><td>".$row["codigo_i"]."</td></tr>";
                    }
                echo "</table>";
                }

                else
                {
                    echo "0 resultados";
                }
  $conexion->close();
}
print("<a href='productos.html' target='_self' rel='noopener noreferrer'><button>regresar</button></a>");
?>