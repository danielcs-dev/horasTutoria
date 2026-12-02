<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta | Horas de Tutoría</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<div class="pagina pagina-registro">
    <div class="panel-info">
        <div class="marca"><span class="marca-icono">H</span> HORAS DE TUTORÍA</div>

        <div class="texto-info">
            <span class="etiqueta">EMPIEZA AQUÍ</span>
            <h1>Tu aprendizaje<br>también se<br><span>acompaña.</span></h1>
            <p>Accede a un entorno pensado para facilitar el contacto entre alumnos y profesores.</p>

            <div class="tarjeta-info">
                <span class="tarjeta-simbolo">“</span>
                <p>Una buena tutoría puede marcar la diferencia.</p>
                <span class="tarjeta-pie">HORAS DE TUTORÍA</span>
            </div>
        </div>

        <div class="pie-info">APRENDER · ACOMPAÑAR · AVANZAR</div>
    </div>

    <div class="panel-formulario">
        <div class="formulario">
            <div class="marca movil"><span class="marca-icono">H</span> HORAS DE TUTORÍA</div>

            <span class="etiqueta">ÚNETE A LA PLATAFORMA</span>
            <h2>Crear una cuenta</h2>
            <p class="subtitulo">Rellena tus datos para crear tu acceso.</p>

            <form method="post" action="registro.php">
                <div class="fila">
                    <div class="campo">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
                    </div>
                    <div class="campo">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" placeholder="Tus apellidos" required>
                    </div>
                </div>

                <label for="dni">DNI</label>
                <input type="text" id="dni" name="dni" placeholder="12345678A" required>

                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="nombre@centro.com" required>

                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Crea una contraseña" required>

                <button type="submit" name="registrar">Crear mi cuenta <span>→</span></button>
            </form>

            <?php if($mensaje != "") { ?>
                <p class="mensaje error"><?php echo htmlspecialchars($mensaje); ?></p>
            <?php } ?>

            <p class="cambio">¿Ya tienes una cuenta? <a href="login.php">Iniciar sesión</a></p>
        </div>
        <div class="pie-movil">© 2026 HORAS DE TUTORÍA · ESPACIO EDUCATIVO</div>
    </div>
</div>

</body>
</html>
