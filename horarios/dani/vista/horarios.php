<?php
// Valores por defecto para poder ver el diseño sin controlador
$mensaje = $mensaje ?? "";
$tipoMensaje = $tipoMensaje ?? "error";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar horarios | Horas de Tutoría</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<div class="pagina">
    <div class="panel-info">
        <div class="marca"><span class="marca-icono">H</span> HORAS DE TUTORÍA</div>

        <div class="texto-info">
            <span class="etiqueta">ESPACIO DEL PROFESORADO</span>
            <h1>Publica tus<br><span>horas libres</span><br>de tutoría.</h1>
            <p>Indica cuándo estás disponible para que los alumnos sepan cuándo pueden reservar.</p>

            <div class="puntos-info">
                <div class="punto"><span class="punto-icono">✓</span> Elige el día y la franja</div>
                <div class="punto"><span class="punto-icono">✓</span> Publica en un solo paso</div>
                <div class="punto"><span class="punto-icono">✓</span> Los alumnos lo verán al momento</div>
            </div>
        </div>

        <div class="pie-info">APRENDER · ACOMPAÑAR · AVANZAR</div>
    </div>

    <div class="panel-formulario">
        <div class="formulario">
            <div class="marca movil"><span class="marca-icono">H</span> HORAS DE TUTORÍA</div>

            <span class="etiqueta">NUEVO HORARIO</span>
            <h2>Publicar horario</h2>
            <p class="subtitulo">Selecciona el día y la franja en la que puedes atender tutorías.</p>

            <form method="post" action="horarios.php">
                <label for="dia">Día de la semana</label>
                <select id="dia" name="dia" required>
                    <option value="">Selecciona un día</option>
                    <option value="Lunes">Lunes</option>
                    <option value="Martes">Martes</option>
                    <option value="Miércoles">Miércoles</option>
                    <option value="Jueves">Jueves</option>
                    <option value="Viernes">Viernes</option>
                </select>

                <div class="fila">
                    <div class="campo">
                        <label for="hora_inicio">Hora de inicio</label>
                        <input type="time" id="hora_inicio" name="hora_inicio" required>
                    </div>
                    <div class="campo">
                        <label for="hora_fin">Hora de fin</label>
                        <input type="time" id="hora_fin" name="hora_fin" required>
                    </div>
                </div>

                <button type="submit" name="publicar">Publicar horario <span>→</span></button>
            </form>

            <?php if($mensaje != "") { ?>
                <p class="mensaje <?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></p>
            <?php } ?>
        </div>
        <div class="pie-movil">© 2026 HORAS DE TUTORÍA · ESPACIO EDUCATIVO</div>
    </div>
</div>

</body>
</html>
