<?php

session_start();
include("database/conexion.php");

$usuario_id = $_SESSION['id'];
$total_reuniones = mysqli_num_rows(
mysqli_query(
$conexion,
"SELECT * FROM reuniones
WHERE usuario_id='$usuario_id'"
)
);

$consulta = mysqli_query(
$conexion,
"SELECT * FROM reuniones
WHERE usuario_id='$usuario_id'"
);


if(!isset($_SESSION['usuario'])){

    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>

<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi Calendario</title>
<style>

body{
    background:#f4f6f9;
    font-family:Segoe UI,sans-serif;
    padding:20px;
}

.tarjeta{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

h1{
    color:#1e3a8a;
}

.calendario{
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:5px;
    margin-bottom:20px;
}

 .dia{
 background:white;
 padding:20px;
 text-align:center;
 border-radius:8px;
 box-shadow:0 0 5px rgba(0,0,0,.1);
 min-height:60px;
}

 .hoy{
 background:#2563eb;
 color:white;
 font-weight:bold;
  font-size:20px;
 border:3px solid #1e3a8a;
}

.reunion{
    background:#eef4ff;
    padding:15px;
    margin-top:10px;
    border-radius:8px;
    border-left:5px solid #2563eb;
}

.contador{
    background:#2563eb;
    color:white;
    display:inline-block;
    padding:10px 15px;
    border-radius:8px;
    margin-bottom:20px;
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

<div class="tarjeta">


<h1>📅 Mi Calendario</h1>
 <p>

<div class="contador">
📊 Total de reuniones:
<strong><?php echo $total_reuniones; ?></strong>
</div>

<br>

<a class="btn" href="dashboard.php">
🏠 Inicio
</a>

<br><br>
<div style="
background:white;
padding:20px;
border-radius:10px;
margin-bottom:20px;
box-shadow:0 0 10px rgba(0,0,0,.08);
">

<h2>
📅
<?php
  $mes = isset($_GET['mes']) ? $_GET['mes'] : date('n');
$anio = isset($_GET['anio']) ? $_GET['anio'] : date('Y');

$mesAnterior = $mes - 1;
$mesSiguiente = $mes + 1;

$anioAnterior = $anio;
$anioSiguiente = $anio;

if($mesAnterior < 1){
$mesAnterior = 12;
$anioAnterior--;
}

if($mesSiguiente > 12){
$mesSiguiente = 1;
$anioSiguiente++;
}

$meses = array(
1=>"Enero",
2=>"Febrero",
3=>"Marzo",
4=>"Abril",
5=>"Mayo",
6=>"Junio",
7=>"Julio",
8=>"Agosto",
9=>"Septiembre",
10=>"Octubre",
11=>"Noviembre",
12=>"Diciembre"
);

echo $meses[$mes]." ".$anio;

?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">

<a class="btn"
href="?mes=<?php echo $mesAnterior; ?>&anio=<?php echo $anioAnterior; ?>">
◀ Mes Anterior </a>

<a class="btn"
href="?mes=<?php echo $mesSiguiente; ?>&anio=<?php echo $anioSiguiente; ?>">
Mes Siguiente ▶ </a>

</div>

</h2>

<p>
Hoy es:
<strong>
<?php echo date('d/m/Y'); ?>
</strong>
</p>

<div class="calendario">

<div class="dia"><strong>Lun</strong></div>
<div class="dia"><strong>Mar</strong></div>
<div class="dia"><strong>Mié</strong></div>
<div class="dia"><strong>Jue</strong></div>
<div class="dia"><strong>Vie</strong></div>
<div class="dia"><strong>Sáb</strong></div>
<div class="dia"><strong>Dom</strong></div>
<?php

$diasMes = cal_days_in_month(
    CAL_GREGORIAN,
    $mes,
    $anio
);

$primerDia = date(
    'N',
    strtotime("$anio-$mes-01")
);

for($vacio=1; $vacio<$primerDia; $vacio++){

    echo "<div class='dia'></div>";

}

for($i=1; $i<=$diasMes; $i++){

    $clase = "";

    if(
        $i == date('d') &&
        $mes == date('n') &&
        $anio == date('Y')
    ){
        $clase = "hoy";
    }

    echo "<div class='dia $clase'>$i</div>";

}

?>



</div>

</div>
<div class="tarjeta">

<h2>📌 Días con reuniones</h2>

<?php

$diasReuniones = mysqli_query(
    $conexion,
    "SELECT DISTINCT dia
     FROM reuniones
     WHERE usuario_id='$usuario_id'"
);

if(mysqli_num_rows($diasReuniones) > 0){

    while($dia = mysqli_fetch_assoc($diasReuniones)){

        echo "<p>🔵 ".$dia['dia']."</p>";

    }

}else{

    echo "<p>No hay reuniones registradas.</p>";

}

?>

</div>

<br>

</div>

<h2>Próximas Reuniones</h2>
<?php

if(mysqli_num_rows($consulta) > 0){

    while($fila = mysqli_fetch_assoc($consulta)){

?>

<div class="reunion">

<strong>👤 Cliente:</strong>
<?php echo $fila['nombre_cliente']; ?>

<br><br>

<strong>📅 Día:</strong>
<?php echo $fila['dia']; ?>

<br><br>

<strong>🕒 Horario:</strong>
<?php echo $fila['hora_inicio']; ?>
-
<?php echo $fila['hora_fin']; ?>

</div>

<?php

    }

}else{

    echo "<p>No tienes reuniones programadas.</p>";

}

?>

</div>

</body>
</html>
