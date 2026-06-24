<?php
session_start();

if(!isset($_SESSION['usuario'])){

    header("Location: login.php");
    exit();
}
include("database/conexion.php");
 $usuario_id = $_SESSION['id'];
$disponibilidades = mysqli_num_rows(
    mysqli_query( $conexion,"SELECT * FROM disponibilidad
         WHERE usuario_id='$usuario_id'"
    )
);

$reuniones = mysqli_num_rows(
    mysqli_query(
        $conexion,
        "SELECT * FROM reuniones
         WHERE usuario_id='$usuario_id'"
    )
);

$clientes = mysqli_num_rows(
    mysqli_query(
        $conexion,
        "SELECT DISTINCT correo_cliente
         FROM reuniones
         WHERE usuario_id='$usuario_id'"
    )
);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cita Plus - Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    background:#f4f6f9;
}

header{
    background:#1e3a8a;
    color:white;
    padding:20px;
    text-align:center;
}

.menu{
    width:250px;
    height:100vh;
    background:#0f172a;
    color:white;
    position:fixed;
    left:0;
    top:0;
    padding-top:100px;
}

.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px;
}

.menu a:hover{
    background:#1e40af;
}

.contenido{
    margin-left:270px;
    padding:30px;
}

.tarjeta{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
    margin-bottom:20px;
}
 .estadisticas{
 display:flex;
 gap:15px;
 flex-wrap:wrap;
}

 .caja{
 flex:1;
 min-width:200px;
 background:#2563eb;
 color:white;
 padding:20px;
 border-radius:10px;
 text-align:center;
}

 .caja h3{
 font-size:30px;
  margin-bottom:10px;
}


</style>

</head>

<body>

<div class="menu">

<h2 style="text-align:center;">Cita Plus</h2>

<a href="calendario.php">📅 Mi Calendario</a>

<a href="disponibilidad.php">⏰ Disponibilidad</a>

<a href="reuniones.php">🤝 Reuniones</a>

<a href="agenda.php?usuario=<?php echo $_SESSION['id']; ?>">📋 Mi Agenda</a>

<a href="logout.php">🚪 Cerrar Sesión</a>

</div>

<div class="contenido">

<header>

<h1>Bienvenido, <?php echo $_SESSION['nombre']; ?></h1>

<p>Gestiona tus reuniones de forma profesional</p>

</header>

<br>

<div class="estadisticas">

<div class="caja">
<h3><?php echo $disponibilidades; ?></h3>
<p>⏰ Disponibilidades</p>
</div>

<div class="caja">
<h3><?php echo $reuniones; ?></h3>
<p>🤝 Reuniones</p>
</div>

<div class="caja">
<h3><?php echo $clientes; ?></h3>
<p>👥 Clientes</p>
</div>

</div>


<br>

<div class="tarjeta">

<h2>📅 Próximas Reuniones</h2>

<?php

$consulta_reuniones = mysqli_query(
    $conexion,
    "SELECT * FROM reuniones
     WHERE usuario_id='$usuario_id'
     LIMIT 5"
);

if(mysqli_num_rows($consulta_reuniones) > 0){

    while($reunion = mysqli_fetch_assoc($consulta_reuniones)){

       echo "

 <p>
  <strong>".$reunion['nombre_cliente']."</strong>
    -  ".$reunion['dia']."
   (".
    date('g:i A', strtotime($reunion['hora_inicio']))
     ." - ".
    date('g:i A', strtotime($reunion['hora_fin']))
    .")
    </p>
     <hr>
     ";

    }

}else{

    echo "<p>No tienes reuniones programadas.</p>";

}

?>

</div>


<div class="tarjeta">

<h2>Disponibilidad</h2>

<p>
Administra los horarios que estarán disponibles para tus clientes.
</p>

<br>

<a href="disponibilidad.php">
Ir a Disponibilidad
</a>

</div>

<div class="tarjeta">

<h2>📋 Compartir Agenda</h2>

<p>
Comparte este enlace con tus clientes para que puedan reservar reuniones contigo:
</p>

<br>

<input
type="text"
id="miEnlace"
value="http://192.168.100.7/citaplus/agenda.php?usuario=<?php echo $_SESSION['id']; ?>"
readonly
style="
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:5px;
">

<br><br>
<button
onclick="copiarEnlace()"
style="
background:#16a34a;
color:white;
padding:10px 15px;
border:none;
border-radius:5px;
cursor:pointer;
">
📋 Copiar Enlace </button>

<br><br>

<a href="http://192.168.100.7/citaplus/agenda.php?usuario=<?php echo $_SESSION['id']; ?>">

<button>
Abrir Mi Agenda
</button>

</a>


</a>

</div>
 <div class="tarjeta">

<h2>🎥 Enlaces de Reunión</h2>

<p>
Próximamente podrás configurar enlaces permanentes de Google Meet y Zoom para compartir automáticamente con tus clientes.
</p>

<br>

<input
type="text"
value="Google Meet - Próximamente"
readonly
style="
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:5px;
">

<br><br>

<input
type="text"
value="Zoom - Próximamente"
readonly
style="
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:5px;
">

<br><br>

<button disabled>
🚧 En Desarrollo
</button>

</div>

</div>
<script>

function copiarEnlace(){

    var enlace =
    document.getElementById("miEnlace");

    enlace.select();
    enlace.setSelectionRange(0,99999);

    navigator.clipboard.writeText(
        enlace.value
    );

    alert("Enlace copiado correctamente");

}

</script>

</body>
</html>