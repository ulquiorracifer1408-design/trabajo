<?php

include("database/conexion.php");

if(!isset($_GET['id'])){


header("Location: index.php");
exit();

}

 $id = $_GET['id'];


$consulta = mysqli_query(
    $conexion,
    "SELECT * FROM disponibilidad WHERE id=$id"
);

 $horario = mysqli_fetch_assoc($consulta);

if(isset($_POST['reservar'])){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $plataforma = $_POST['plataforma'];
    $usuario_id = $horario['usuario_id'];

   mysqli_query(
$conexion,
"INSERT INTO reuniones
(
nombre_cliente,
correo_cliente,
plataforma,
dia,
hora_inicio,
hora_fin,
usuario_id
)
VALUES
(
'$nombre',
'$correo',
'$plataforma',
'".$horario['dia']."',
'".$horario['hora_inicio']."',
'".$horario['hora_fin']."',
'$usuario_id'
)"
);


    mysqli_query(
        $conexion,
        "DELETE FROM disponibilidad WHERE id=$id"
    );

    header("Location: confirmacion.php");
exit();
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reservar Reunión</title>

<style>

body{
    background:#f4f6f9;
    font-family:Segoe UI,sans-serif;
    padding:30px;
}

.tarjeta{
    max-width:600px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

h1{
    color:#1e3a8a;
    margin-bottom:20px;
}

.info{
    background:#eef4ff;
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin-top:5px;
    margin-bottom:15px;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
}

</style>

</head>
<body>

<div class="tarjeta">

<h1>📅 Reservar Reunión</h1>

<div class="info">


<p><strong>Día:</strong> <?php echo $horario['dia']; ?></p>

<p><strong>Hora Inicio:</strong> <?php echo $horario['hora_inicio']; ?></p>

<p><strong>Hora Fin:</strong> <?php echo $horario['hora_fin']; ?></p>

</div>

<form method="POST">

<label>Nombre:</label>
<input type="text" name="nombre" required>

<br><br>

<label>Correo:</label>
<input type="email" name="correo" required>

<br><br>
<label>Plataforma:</label>

<select name="plataforma" required>

<option value="Google Meet">
Google Meet
</option>

<option value="Zoom">
Zoom
</option>

</select>

<br><br>

<button type="submit" name="reservar">
Reservar
</button>

</form>

</div>

</body>
</html>