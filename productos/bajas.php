<html>
<head>
    <title>Document</title>
    <style>
        ::placeholder{
                color: black;
            }
            body{
                background-color: rgb(173, 203, 232);
            font-family:'roboto',sans-serif;
        }
            table{
                width: 850px;
                height: 750px;
                margin: 0 auto;
                border: 5px solid rgb(88, 82, 82);
            }
            h1{
                text-align: center;
                font-size: 60px;
                color: black;
            }
            #formulario{
                background: linear-gradient(0deg, rgb(210, 166, 166) 17%, rgb(175, 138, 138) 55% ,rgb(171, 135, 135)92%);
                height: 150px;
                color: black;
                border: 10px solid rgb(88, 82, 82);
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
            #bot{
                border: none;
                padding: 5px 5px;
                text-decoration: none;
                cursor: pointer;
                transition: transform 0.3s;
            
                outline: none;
                border-radius: 15px;
                box-shadow: 0 0 5px #1a1b1b, 0 0 5px #151a1a, 0 0 10px #121919, 0 0 30px #0a2021;
            }
            #reset{
                transition: transform 0.3s;
                box-shadow: 0 0 5px #1a1b1b, 0 0 5px #0b0e0e, 0 0 10px #050909, 0 0 30px #061617;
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
    color: black;
    background: linear-gradient(0deg, rgb(210, 166, 166) 17%, rgb(175, 138, 138) 55% ,rgb(171, 135, 135)92%);
    border: 5px solid rgb(88, 82, 82);
    font-size: 30px;
}
    </style>
</head>
<body>
    <form action="bajas.php" method="post">
        <table>
            <tr>
                <td><h1 id="formulario">Formulario de bajas</h1></td>
        </tr>
        <tr>
            <td><input type="number" name="codigo_i" placeholder="Codigo_i"></td>
        </tr>
        <tr>
            <td><input type="reset" value="resetear datos" id="reset"></td>
        </tr>
        <tr>
            <td><input type="submit" value="Borrar datos" id="bot"></td>
        </tr>
        </table>
    </form>
    <hr border=" 5px solid #08f7fe">
    <a href="productos.html" target="_self" rel="noopener noreferrer"><button>regresar</button></a>
</body>
</html>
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
