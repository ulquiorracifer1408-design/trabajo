<?php
include("database/conexion.php");

if(isset($_POST['registrar'])){

    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $verificar = mysqli_query(
        $conexion,
        "SELECT * FROM usuarios WHERE usuario='$usuario' OR correo='$correo'"
    );

    if(mysqli_num_rows($verificar) > 0){

        echo "<script>alert('El usuario o correo ya existe');</script>";

    } else {

        $sql = "INSERT INTO usuarios(nombre, usuario, correo, password)
                VALUES('$nombre','$usuario','$correo','$password')";

        $resultado = mysqli_query($conexion, $sql);

        if($resultado){
            header("Location: login.php");
            exit();
        } else {
            echo "<script>alert('Error al registrar usuario');</script>";
        }
    }
}
?>

<!DOCTYPE html>

<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear Cuenta</title>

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
    max-width:450px;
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
    background:#9333ea;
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

<h1>Crear Cuenta</h1>

<form method="POST">

<input type="text" name="nombre" placeholder="Nombre completo" required>

<input type="text" name="usuario" placeholder="Usuario" required>

<input type="email" name="correo" placeholder="Correo electrónico" required>

<input type="password" name="password" placeholder="Contraseña" required>

<button type="submit" name="registrar">
Crear Cuenta
</button>

</form>

<br>

<p>
¿Ya tienes cuenta?
<a href="login.php">Iniciar Sesión</a>
</p>

</div>

</body>
</html>
