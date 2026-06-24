<?php

session_start();

include("database/conexion.php");

$usuario_id = $_GET['usuario'];

$usuario = mysqli_fetch_assoc(
    mysqli_query(
        $conexion,
        "SELECT * FROM usuarios
         WHERE id='$usuario_id'"
    )
);

?>

<!DOCTYPE html>

<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agenda Disponible</title>

<style>

body{
    background:#f4f6f9;
    font-family:Segoe UI,sans-serif;
    padding:30px;
}

h1{
    color:#1e3a8a;
    text-align:center;
    margin-bottom:20px;
}

h2{
    color:#1e3a8a;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

th{
    background:#1e3a8a;
    color:white;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

.btn{
    background:#2563eb;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}

</style>

</head>
<body>

<h1>
📅 Agenda de <?php echo $usuario['nombre']; ?>
</h1>

<p>
Seleccione uno de los horarios disponibles para reservar una reunión.
</p>

<br>

<h2>Horarios Disponibles</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Día</th>
    <th>Hora Inicio</th>
    <th>Hora Fin</th>
    <th>Acción</th>
</tr>

<?php

$consulta = mysqli_query(
    $conexion,
    "SELECT * FROM disponibilidad
     WHERE usuario_id='$usuario_id'"
);
 if(mysqli_num_rows($consulta) == 0){


  echo "
  <tr>
    <td colspan='4'>
    No hay horarios disponibles actualmente
    </td>
  </tr>
  ";
}

while($fila = mysqli_fetch_assoc($consulta)){

?>

<tr>

<td><?php echo $fila['dia']; ?></td>

<td><?php echo $fila['hora_inicio']; ?></td>

<td><?php echo $fila['hora_fin']; ?></td>

<td>

<a
class="btn"
href="reservar.php?id=<?php echo $fila['id']; ?>">
Reservar </a>

</td>

</tr>

<?php

}

?>

</table>

</body>
</html>
