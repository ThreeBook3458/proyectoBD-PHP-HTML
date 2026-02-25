
<html>
<style>
        body{
            background-color: rgb(0, 124, 128);
        }
        ::placeholder{
                color: rgb(255, 255, 255);
        }
        h1{
                text-align: center;
                font-size: 60px;
                color: white;
        }
        input{
                border-color: #08f7fe;
                border-radius: 25px;
                height: 70px;
                width: 800px;
                font-size: 50px;
                background: linear-gradient(0deg, rgb(49, 52, 61) 17%, rgb(57, 57, 72) 55%, rgb(45, 45, 53)92%);
                color: white;
    
        }   
        table{
                width: 850px;
                height: 750px;
                margin: 0 auto;
                border: 5px solid rgb(59, 56, 56);
        }
        #formulario{
                background: linear-gradient(0deg, rgb(49, 52, 61) 17%, rgb(57, 57, 72) 55%, rgb(45, 45, 53)92%);
                height: 150px;
                color: white;
                border: 10px solid #08f7fe;
        }
        input[type=submit]:hover {
            transform: scale(1.1);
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
                <td><h1 id="formulario"> Formulario de actualizar</h1></td>
            </tr>
            <tr>
                <td> <input type="text" name="id_empleado" placeholder="Id de empleado"></td>
            </tr>
            <tr>
                <td> <input type="text" name="campo" placeholder="Campo a cambiar"></td>
            </tr>
            <tr>
                <td><input type="text" name="nuevo_valor" placeholder="Nuevo valor"></td>
            </tr>
            <tr>
                <td><input type="reset" value="resetear datos" id="reset"></td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="actualizar" id="bot">
                </td>
            </tr>
        </table>
      </form>
      <hr border=" 5px solid #08f7fe">
<a href="proveedores.html" target="_self" rel="noopener noreferrer"><button>regresar</button></a>
</div>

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
  $id_empleado = $_POST["id_empleado"];

  $sql = "UPDATE proveedor SET $campo='$nuevo_valor' WHERE id=$id_empleado";

  if ($conn->query($sql) === TRUE) {
    echo "Registro actualizado correctamente";
  } else {
    echo "Error actualizando registro: " . $conn->error;
  }
}

$conn->close();
?>