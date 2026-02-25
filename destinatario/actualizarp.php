<!DOCTYPE html>
<html>
<body>
  <style>
     ::placeholder{
                color: white;
            }
            body{
            font-family:'roboto',sans-serif;
        }
            table{
                width: 850px;
                height: 750px;
                margin: 0 auto;
                border: 5px solid black;
            }
            h1{
                text-align: center;
                font-size: 60px;
                color: white;
            }
            #formulario{
                background: linear-gradient(0deg, rgb(167, 158, 158) 17%, rgb(118, 110, 110) 55% ,rgb(68, 67, 67)92%);
                height: 150px;
                color: white;
                border: 10px solid #0d0d0d;
            }
            input{
                border-color: #0a0b0b;
                border-radius: 25px;
                height: 70px;
                width: 800px;
                font-size: 50px;
                background: linear-gradient(0deg,rgb(167, 158, 158) 17%, rgb(118, 110, 110) 55% ,rgb(68, 67, 67)92%);
                color: white;
    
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
    color: white;
    background: linear-gradient(0deg, rgb(167, 158, 158) 17%, rgb(118, 110, 110) 55% ,rgb(68, 67, 67)92%);
    border: 5px solid #090a0a;
    font-size: 30px;
}
  </style>
<form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
<table>
  <tr>
    <td><h1 id="formulario">Formulario de actualización</h1></td>
  </tr>
  <tr>
    <td><input type="text" name="codigo" placeholder="Codigo I"></td>
  </tr>
  <tr>
    <td><input type="text" name="campo" placeholder="Campo a cambiar"></td>
  </tr>
  <tr>
    <td><input type="text" name="nuevo_valor" placeholder="Nuevo valor"></td>
  </tr>
  <tr>
    <td><input type="reset" value="resetear datos" id="reset"></td>
  </tr>
  <tr>
    <td><input type="submit" value="Actualizar datos" id="bot"></td>
  </tr>   
</table>
</form>
<hr border=" 5px solid #08f7fe">
    <a href="destinatario.html" target="_self" rel="noopener noreferrer"><button>regresar</button></a>
</body>
</html>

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
  $campo = $_POST["campo"];
  $nuevo_valor = $_POST["nuevo_valor"];
  $id_empleado = $_POST["codigo"];

  $sql = "UPDATE destinatario SET $campo='$nuevo_valor' WHERE codigo_i=$id_empleado";

  if ($conn->query($sql) === TRUE) {
    echo "Registro actualizado correctamente";
  } else {
    echo "Error actualizando registro: " . $conn->error;
  }
}

$conn->close();
?>