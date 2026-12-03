<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Horas de Tutoría</title>
    <link rel="stylesheet" href="../../comun/css/estilos.css">
</head>
<body class="fondo-acceso">
<div class="acceso">
    <div class="acceso-lateral">
        <div class="marca"><span class="marca-icono">H</span> HORAS DE TUTORÍA</div>
        <div>
            <span class="etiqueta">CREA TU CUENTA</span>
            <h1>Organiza tus<br><span>tutorías.</span></h1>
            <p>Accede a un espacio pensado para mejorar la comunicación y el seguimiento académico.</p>
        </div>
        <small>APRENDER · ACOMPAÑAR · AVANZAR</small>
    </div>
    <div class="acceso-form">
        <span class="etiqueta">ÚNETE A LA PLATAFORMA</span>
        <h2>Crear una cuenta</h2>
        <p class="texto-suave">Rellena tus datos para registrarte como alumno.</p>
        <form method="post" action="registro.php">
            <label>Apellidos</label>
            <input type="text" name="apellidos" required>
            <label>Nombre</label>
            <input type="text" name="nombre" required>
            <label>DNI</label>
            <input type="text" name="dni" required>
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Contraseña</label>
            <input type="password" name="password" required>
            <button type="submit" name="registrar">Crear cuenta <span>→</span></button>
        </form>
        <p class="mensaje"><?php echo $mensaje; ?></p>
        <p class="enlace-cambio">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</div>
</body>
</html>
