<?php
// Valores por defecto para poder ver el diseño sin controlador
$mensaje = $mensaje ?? "";
$tipoMensaje = $tipoMensaje ?? "error";
$horarios = $horarios ?? [];
$diasPermitidos = $diasPermitidos ?? ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"];
$editando = $editando ?? false;
$idEditar = $idEditar ?? "";
$valorDia = $valorDia ?? "";
$valorInicio = $valorInicio ?? "";
$valorFin = $valorFin ?? "";

// Ordenar la lista por día de la semana y hora de inicio
$ordenDias = ["Lunes" => 1, "Martes" => 2, "Miércoles" => 3, "Jueves" => 4, "Viernes" => 5];
usort($horarios, function($a, $b) use ($ordenDias) {
    if($ordenDias[$a['dia']] !== $ordenDias[$b['dia']]) {
        return $ordenDias[$a['dia']] <=> $ordenDias[$b['dia']];
    }
    return strcmp($a['hora_inicio'], $b['hora_inicio']);
});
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

            <?php if($editando) { ?>
                <span class="etiqueta">EDITANDO HORARIO</span>
                <h2>Editar horario</h2>
                <p class="subtitulo">Corrige el día o la franja y guarda los cambios.</p>
            <?php } else { ?>
                <span class="etiqueta">NUEVO HORARIO</span>
                <h2>Publicar horario</h2>
                <p class="subtitulo">Selecciona el día y la franja en la que puedes atender tutorías.</p>
            <?php } ?>

            <form method="post" action="horarios.php">
                <?php if($editando) { ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($idEditar); ?>">
                <?php } ?>

                <label for="dia">Día de la semana</label>
                <select id="dia" name="dia" required>
                    <option value="">Selecciona un día</option>
                    <?php foreach($diasPermitidos as $dia) { ?>
                        <option value="<?php echo $dia; ?>" <?php if($valorDia === $dia) { echo "selected"; } ?>><?php echo $dia; ?></option>
                    <?php } ?>
                </select>

                <div class="fila">
                    <div class="campo">
                        <label for="hora_inicio">Hora de inicio</label>
                        <input type="time" id="hora_inicio" name="hora_inicio" value="<?php echo htmlspecialchars($valorInicio); ?>" required>
                    </div>
                    <div class="campo">
                        <label for="hora_fin">Hora de fin</label>
                        <input type="time" id="hora_fin" name="hora_fin" value="<?php echo htmlspecialchars($valorFin); ?>" required>
                    </div>
                </div>

                <?php if($editando) { ?>
                    <button type="submit" name="guardar_cambios">Guardar cambios <span>→</span></button>
                    <a class="cancelar" href="horarios.php">Cancelar</a>
                <?php } else { ?>
                    <button type="submit" name="publicar">Publicar horario <span>→</span></button>
                <?php } ?>
            </form>

            <?php if($mensaje != "") { ?>
                <p class="mensaje <?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></p>
            <?php } ?>

            <div class="horarios">
                <h3>Horarios publicados</h3>

                <?php if(count($horarios) == 0) { ?>
                    <p class="sin-horarios">Todavía no has publicado ningún horario.</p>
                <?php } else { ?>
                    <?php foreach($horarios as $horario) { ?>
                        <div class="horario">
                            <div class="horario-info">
                                <span class="horario-dia"><?php echo htmlspecialchars($horario['dia']); ?></span>
                                <span class="horario-horas">
                                    <?php echo htmlspecialchars($horario['hora_inicio']); ?> - <?php echo htmlspecialchars($horario['hora_fin']); ?>
                                </span>
                            </div>

                            <div class="acciones">
                                <a class="btn-accion btn-editar" href="horarios.php?editar=<?php echo urlencode($horario['id']); ?>">Editar</a>

                                <form class="form-eliminar" method="post" action="horarios.php">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($horario['id']); ?>">
                                    <button type="submit" name="eliminar" class="btn-accion btn-eliminar">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
        <div class="pie-movil">© 2026 HORAS DE TUTORÍA · ESPACIO EDUCATIVO</div>
    </div>
</div>

</body>
</html>
