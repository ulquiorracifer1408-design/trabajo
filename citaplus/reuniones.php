<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header("Location: login.php");
    exit();
}

include("database/conexion.php");

$usuario_id = $_SESSION['id'];

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Reuniones</title>

<style>

body{
    background:#f4f6f9;
    font-family:Segoe UI,sans-serif;
    padding:20px;
}

h1{
    color:#1e3a8a;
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
}.reunion{
    background:white;
    padding:20px;
    margin-bottom:15px;
    border-left:5px solid #2563eb;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.08);
}

.btn{
    background:#2563eb;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

</style>

</head>
<body>


<h1>Reuniones Reservadas</h1>

<a class="btn" href="dashboard.php">🏠 Inicio</a>

<br><br>

<?php

$consulta = mysqli_query(
    $conexion,
    "SELECT * FROM reuniones
     WHERE usuario_id='$usuario_id'"
);

if(mysqli_num_rows($consulta) > 0){

    while($fila = mysqli_fetch_assoc($consulta)){

?>

<div class="reunion">

<h3>
👤 <?php echo $fila['nombre_cliente']; ?>
</h3>

<p>
📧 <?php echo $fila['correo_cliente']; ?>
</p>

<p>
📅 <?php echo $fila['dia']; ?>
</p>

 <p> 
    💻 <?php echo $fila['plataforma']; ?> 
</p>

<p>
🕒

<?php
echo date(
    "g:i A",
    strtotime($fila['hora_inicio'])
);
?>

<?php
echo date(
    "g:i A",
    strtotime($fila['hora_fin'])
);
?>

</p>


</div>

<?php

    }

}else{

    echo "<p>No tienes reuniones reservadas.</p>";

}

?>

</body>
</html>