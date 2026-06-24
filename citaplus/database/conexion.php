<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "citaplus";

$conexion = mysqli_connect(
    $servidor,
    $usuario,
    $contrasena,
    $basedatos
);

if(!$conexion){
    die("Error de conexión");
}

?>
