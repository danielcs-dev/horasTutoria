<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso | Horas de Tutoría</title>
    <link rel="stylesheet" href="../../comun/css/estilos.css">
</head>
<body class="fondo-acceso">
<div class="acceso">
    <div class="acceso-lateral">
        <div class="marca"><span class="marca-icono">H</span> HORAS DE TUTORÍA</div>
        <div>
            <span class="etiqueta">ESPACIO EDUCATIVO</span>
            <h1>Tu tiempo para<br><span>aprender.</span></h1>
            <p>Un punto de encuentro entre profesores y alumnos para organizar las tutorías.</p>
        </div>
        <small>APRENDER · ACOMPAÑAR · AVANZAR</small>
    </div>
    <div class="acceso-form">
        <span class="etiqueta">BIENVENIDO/A</span>
        <h2>Iniciar sesión</h2>
        <p class="texto-suave">Introduce tus datos para acceder a la plataforma.</p>
        <form method="post" action="login.php">
            <label>Email</label>
            <input type="email" name="email" placeholder="tu@email.com" required>
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Tu contraseña" required>
            <button type="submit" name="login">Entrar en mi espacio <span>→</span></button>
        </form>
        <p class="mensaje"><?php echo $mensaje; ?></p>
        <p class="enlace-cambio">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
    </div>
</div>
</body>
</html>
