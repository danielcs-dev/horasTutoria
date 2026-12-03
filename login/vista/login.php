<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso | Horas de Tutoría</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<div class="pagina">
    <div class="panel-info">
        <div class="marca"><span class="marca-icono">H</span> HORAS DE TUTORÍA</div>

        <div class="texto-info">
            <span class="etiqueta">UN ESPACIO PARA APRENDER</span>
            <h1>Conectamos<br><span>profesores</span><br>y alumnos.</h1>
            <p>Organiza tus tutorías, resuelve dudas y mantén una comunicación más cercana con tu centro.</p>

            <div class="puntos-info">
                <div class="punto"><span class="punto-icono">✓</span> Seguimiento académico</div>
                <div class="punto"><span class="punto-icono">✓</span> Tutorías más organizadas</div>
                <div class="punto"><span class="punto-icono">✓</span> Un espacio para todos</div>
            </div>
        </div>

        <div class="pie-info">APRENDER · ACOMPAÑAR · AVANZAR</div>
    </div>

    <div class="panel-formulario">
        <div class="formulario">
            <div class="marca movil"><span class="marca-icono">H</span> HORAS DE TUTORÍA</div>

            <?php if($logueado) { ?>
                <span class="etiqueta">ACCESO CORRECTO</span>
                <h2>¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</h2>
                <p class="subtitulo">Has iniciado sesión correctamente.</p>
            <?php } else { ?>
                <span class="etiqueta">TU ESPACIO EDUCATIVO</span>
                <h2>Iniciar sesión</h2>
                <p class="subtitulo">Introduce tus datos para acceder a tu cuenta.</p>

                <form method="post" action="login.php">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="nombre@centro.com" required>

                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="Tu contraseña" required>

                    <button type="submit" name="login">Acceder a mi espacio <span>→</span></button>
                </form>

                <?php if($mensaje != "") { ?>
                    <p class="mensaje <?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></p>
                <?php } ?>

                <p class="cambio">¿Todavía no tienes cuenta? <a href="registro.php">Crear cuenta</a></p>
            <?php } ?>
        </div>
        <div class="pie-movil">© 2026 HORAS DE TUTORÍA · ESPACIO EDUCATIVO</div>
    </div>
</div>

</body>
</html>
