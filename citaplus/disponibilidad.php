<?php
session_start();

if(!isset($_SESSION['usuario'])){

    header("Location: login.php");
    exit();
}
include("database/conexion.php");
if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    mysqli_query(
        $conexion,
        "DELETE FROM disponibilidad WHERE id=$id"
    );

    header("Location: disponibilidad.php");
    exit();
}

if(isset($_POST['guardar'])){

    $dia = $_POST['dia'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin']; 

if($hora_inicio >= $hora_fin){


  echo "<script>
  alert('La hora de inicio debe ser menor que la hora final');
  </script>";


   }else{


    $usuario_id = $_SESSION['id'];

    $verificar = mysqli_query(
        $conexion,
        "SELECT * FROM disponibilidad
         WHERE usuario_id='$usuario_id'
         AND dia='$dia'
         AND hora_inicio='$hora_inicio'
         AND hora_fin='$hora_fin'"
    );

    if(mysqli_num_rows($verificar) > 0){

        echo "<script>
                alert('Ese horario ya existe');
              </script>";

    }else{

        $sql = "INSERT INTO disponibilidad
                (usuario_id,dia,hora_inicio,hora_fin)
                VALUES
                ('$usuario_id','$dia','$hora_inicio','$hora_fin')";

        mysqli_query($conexion,$sql);

        header("Location: disponibilidad.php");
        exit();
    }
   }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Disponibilidad</title>

<style>

body{
    background:#f4f6f9;
    font-family:Segoe UI,sans-serif;
    padding:20px;
}

h1,h2{
    color:#1e3a8a;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:5px;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#1e3a8a;
    color:white;
}

th,td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

a{
    color:red;
    text-decoration:none;
}.btn{
 background:#2563eb;
 color:white;
 padding:10px 15px;
 text-decoration:none;
 border-radius:5px;
 display:inline-block;
}.horario{
 background:white;
 padding:15px;
 margin-top:10px;
 border-radius:8px;
 border-left:5px solid #2563eb;
 box-shadow:0 0 5px rgba(0,0,0,.1);
}

 .eliminar{
 color:red;
 font-weight:bold;
}



</style>

</head>
<body>


<h1>Configurar Disponibilidad</h1>
<a class="btn" href="dashboard.php">
🏠 Inicio
</a>
<br><br>
<form method="POST">

<label>Día:</label>

<select name="dia">

<option>Lunes</option>
<option>Martes</option>
<option>Miércoles</option>
<option>Jueves</option>
<option>Viernes</option>
<option>Sábado</option>
<option>Domingo</option>

</select>

<br><br>

<label>Hora Inicio:</label>

<input type="time" name="hora_inicio" required>

<br><br>

<label>Hora Fin:</label>

<input type="time" name="hora_fin" required>

<br><br>

<button type="submit" name="guardar">
Guardar Horario
</button>

</form>

<hr>

<h2>Mis Horarios Disponibles</h2>

<?php

$usuario_id = $_SESSION['id'];

$consulta = "SELECT * FROM disponibilidad
             WHERE usuario_id='$usuario_id'";

$resultado = mysqli_query($conexion,$consulta);

while($fila = mysqli_fetch_assoc($resultado)){

?>

<div class="horario">

<strong>📅 Día:</strong>

<?php echo $fila['dia']; ?>

<br><br>

<strong>🕒 Horario:</strong>

<?php echo $fila['hora_inicio']; ?>

<?php echo $fila['hora_fin']; ?>

<br><br>

<a class="eliminar"
href="disponibilidad.php?eliminar=<?php echo $fila['id']; ?>">
🗑 Eliminar </a>

</div>

<?php
}
?>

</body>
</html>