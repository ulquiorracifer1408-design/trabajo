<?php
session_start();
include("database/conexion.php");

if(isset($_POST['ingresar'])){

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $consulta = "SELECT * FROM usuarios
                 WHERE usuario='$usuario'
                 AND password='$password'";

    $resultado = mysqli_query($conexion,$consulta);

  if(mysqli_num_rows($resultado) > 0){

    $datos = mysqli_fetch_assoc($resultado);

    $_SESSION['id'] = $datos['id'];
    $_SESSION['nombre'] = $datos['nombre'];
    $_SESSION['usuario'] = $datos['usuario'];

    header("Location: dashboard.php");
    exit();

}else{

        echo "<h3>Usuario o contraseña incorrectos</h3>";

    }
}
?>
<!DOCTYPE html>

<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar Sesión</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e3a8a,#9333ea);
}

.contenedor{
    width:90%;
    max-width:400px;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(10px);
    border-radius:20px;
    padding:40px;
    color:white;
    text-align:center;
    box-shadow:0 0 25px rgba(0,0,0,.3);
}

h1{
    margin-bottom:25px;
}

input{
    width:100%;
    padding:15px;
    margin:10px 0;
    border:none;
    border-radius:10px;
}

button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

a{
    color:white;
}

</style>

</head>
<body>

<div class="contenedor">

<h1>Iniciar Sesión</h1>

<form method="POST">

<input
type="text"
name="usuario"
placeholder="Usuario"
required>

<input
type="password"
name="password"
placeholder="Contraseña"
required>

<button
type="submit"
name="ingresar">
Ingresar </button>

</form>

<br>

<p>
¿No tienes cuenta?
<a href="registro.php">Crear Cuenta</a>
</p>

</div>

</body>
</html>

