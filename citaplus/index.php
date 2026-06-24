<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cita Plus</title>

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
    max-width:500px;

    background:rgba(255,255,255,0.1);

    backdrop-filter:blur(10px);

    border-radius:20px;

    padding:40px;

    text-align:center;

    color:white;

    box-shadow:0 0 25px rgba(0,0,0,.3);
}

h1{
    font-size:60px;
    margin-bottom:15px;
}

p{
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
    margin-top:10px;

    cursor:pointer;

    font-size:16px;
    font-weight:bold;
}

.login{
    background:#2563eb;
    color:white;
}

.registro{
    background:#9333ea;
    color:white;
}

.beneficios{
    text-align:left;
    margin-top:25px;
}

.beneficios div{
    margin-top:10px;
}

</style>

</head>

<body>

<div class="contenedor">

<h1>CITA PLUS</h1>

<p>
Organiza reuniones de manera profesional y comparte tu disponibilidad con tus clientes.
</p>

<a href="login.php">

<button class="login">
Iniciar Sesión
</button>

</a>

<a href="registro.php">

<button class="registro">
Crear Cuenta
</button>

</a>

<div class="beneficios">

<div>✅ Comparte tu disponibilidad</div>

<div>✅ Calendario interactivo</div>

<div>✅ Evita conflictos de horario</div>

<div>✅ Recordatorios automáticos</div>

</div>

</div>

</body>
</html>