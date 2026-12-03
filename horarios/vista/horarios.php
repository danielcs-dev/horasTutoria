<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horas de Tutoría</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="fondo-panel">
<header class="barra">
    <a class="marca marca-oscura" href="horarios.php"><span class="marca-icono">H</span> HORAS DE TUTORÍA</a>
    <div class="usuario">
        <span><?php echo $_SESSION['usuario_nombre']; ?> · <?php echo ucfirst($rol); ?></span>
        <a href="logout.php">Cerrar sesión</a>
    </div>
</header>

<main class="contenedor">
    <section class="bienvenida">
        <div>
            <span class="etiqueta">PANEL PRINCIPAL</span>
            <h1><?php if($rol == 'profesor') { ?>Gestiona tus tutorías<?php } else { ?>Encuentra tu próxima tutoría<?php } ?></h1>
            <p><?php if($rol == 'profesor') { ?>Publica tus horas disponibles para que los alumnos puedan reservarlas.<?php } else { ?>Consulta los horarios publicados por tus profesores y reserva el que necesites.<?php } ?></p>
        </div>
        <div class="bienvenida-icono">✦</div>
    </section>

    <?php if($mensaje != "") { ?>
        <div class="aviso"><?php echo $mensaje; ?></div>
    <?php } ?>

    <?php if($rol == 'profesor') { ?>
        <div class="columnas">
            <section class="tarjeta formulario-horario">
                <span class="etiqueta"><?php if($horarioEditar) { ?>MODIFICAR PUBLICACIÓN<?php } else { ?>NUEVA PUBLICACIÓN<?php } ?></span>
                <h2><?php if($horarioEditar) { ?>Editar horario<?php } else { ?>Publicar horario disponible<?php } ?></h2>
                <form method="post" action="horarios.php">
                    <?php if($horarioEditar) { ?>
                        <input type="hidden" name="id" value="<?php echo $horarioEditar['id']; ?>">
                    <?php } ?>
                    <label>Título de la tutoría</label>
                    <input type="text" name="titulo" placeholder="Ej. Resolución de dudas" value="<?php if($horarioEditar) { echo $horarioEditar['titulo']; } ?>" required>
                    <label>Asignatura</label>
                    <input type="text" name="asignatura" placeholder="Ej. Desarrollo web" value="<?php if($horarioEditar) { echo $horarioEditar['asignatura']; } ?>" required>
                    <div class="fila">
                        <div><label>Fecha</label><input type="date" name="fecha" value="<?php if($horarioEditar) { echo $horarioEditar['fecha']; } ?>" required></div>
                        <div><label>Aula</label><input type="text" name="aula" placeholder="Ej. Aula 2.4" value="<?php if($horarioEditar) { echo $horarioEditar['aula']; } ?>"></div>
                    </div>
                    <div class="fila">
                        <div><label>Hora de inicio</label><input type="time" name="hora_inicio" value="<?php if($horarioEditar) { echo $horarioEditar['hora_inicio']; } ?>" required></div>
                        <div><label>Hora de fin</label><input type="time" name="hora_fin" value="<?php if($horarioEditar) { echo $horarioEditar['hora_fin']; } ?>" required></div>
                    </div>
                    <label>Número de plazas</label>
                    <input type="number" name="plazas" min="1" value="<?php if($horarioEditar) { echo $horarioEditar['plazas']; } else { echo '1'; } ?>" required>
                    <label>Descripción (opcional)</label>
                    <textarea name="descripcion" rows="3" placeholder="Información adicional para los alumnos"><?php if($horarioEditar) { echo $horarioEditar['descripcion']; } ?></textarea>
                    <button type="submit" name="<?php if($horarioEditar) { ?>actualizar<?php } else { ?>publicar<?php } ?>"><?php if($horarioEditar) { ?>Guardar cambios<?php } else { ?>Publicar horario<?php } ?> <span>→</span></button>
                    <?php if($horarioEditar) { ?><a class="cancelar" href="horarios.php">Cancelar edición</a><?php } ?>
                </form>
            </section>

            <section class="zona-listado">
                <div class="encabezado-listado">
                    <div><span class="etiqueta">TU AGENDA</span><h2>Horarios publicados</h2></div>
                    <span class="contador"><?php echo count($horarios); ?> horarios</span>
                </div>
                <?php if(count($horarios) == 0) { ?>
                    <div class="vacio"><div>◷</div><h3>Aún no has publicado horarios</h3><p>Utiliza el formulario para crear tu primera tutoría.</p></div>
                <?php } else { ?>
                    <?php foreach($horarios as $h) { ?>
                        <article class="horario">
                            <div class="fecha-card"><strong><?php echo date('d', strtotime($h['fecha'])); ?></strong><span><?php echo date('M', strtotime($h['fecha'])); ?></span></div>
                            <div class="detalle-horario">
                                <span class="asignatura"><?php echo $h['asignatura']; ?></span>
                                <h3><?php echo $h['titulo']; ?></h3>
                                <p>◷ <?php echo substr($h['hora_inicio'],0,5); ?> - <?php echo substr($h['hora_fin'],0,5); ?> · <?php echo $h['aula']; ?></p>
                            </div>
                            <div class="acciones">
                                <a href="horarios.php?editar=<?php echo $h['id']; ?>">Editar</a>
                                <form method="post" action="horarios.php" onsubmit="return confirm('¿Seguro que quieres borrar este horario?');">
                                    <input type="hidden" name="id" value="<?php echo $h['id']; ?>">
                                    <button class="boton-borrar" type="submit" name="borrar">Borrar</button>
                                </form>
                            </div>
                        </article>
                    <?php } ?>
                <?php } ?>
            </section>
        </div>
    <?php } else { ?>
        <section class="zona-listado">
            <div class="encabezado-listado"><div><span class="etiqueta">HORARIOS DISPONIBLES</span><h2>Reserva una tutoría</h2></div><span class="contador"><?php echo count($horarios); ?> disponibles</span></div>
            <?php if(count($horarios) == 0) { ?>
                <div class="vacio"><div>◷</div><h3>No hay horarios publicados</h3><p>Cuando un profesor publique una tutoría, aparecerá aquí.</p></div>
            <?php } else { ?>
                <div class="rejilla-horarios">
                <?php foreach($horarios as $h) { ?>
                    <article class="tarjeta-disponible">
                        <span class="etiqueta"><?php echo $h['asignatura']; ?></span>
                        <h3><?php echo $h['titulo']; ?></h3>
                        <p class="profesor">Profesor: <?php echo $h['profesor_nombre'] . ' ' . $h['profesor_apellidos']; ?></p>
                        <div class="datos-cita"><span>▣ <?php echo date('d/m/Y', strtotime($h['fecha'])); ?></span><span>◷ <?php echo substr($h['hora_inicio'],0,5); ?> - <?php echo substr($h['hora_fin'],0,5); ?></span><span>⌂ <?php echo $h['aula']; ?></span></div>
                        <?php if($h['descripcion'] != "") { ?><p class="descripcion"><?php echo $h['descripcion']; ?></p><?php } ?>
                        <div class="pie-tarjeta"><span><?php echo $h['plazas_libres']; ?> plazas libres</span>
                            <form method="post" action="horarios.php"><input type="hidden" name="horario_id" value="<?php echo $h['id']; ?>"><button type="submit" name="reservar" <?php if($h['plazas_libres'] <= 0) { ?>disabled<?php } ?>>Reservar</button></form>
                        </div>
                    </article>
                <?php } ?>
                </div>
            <?php } ?>
        </section>

        <section class="zona-listado mis-reservas">
            <div class="encabezado-listado"><div><span class="etiqueta">TU AGENDA</span><h2>Mis reservas</h2></div><span class="contador"><?php echo count($reservas); ?> reservas</span></div>
            <?php if(count($reservas) == 0) { ?><p class="texto-suave">Todavía no has reservado ninguna tutoría.</p><?php } else { ?>
                <?php foreach($reservas as $r) { ?>
                    <article class="reserva">
                        <div><strong><?php echo $r['titulo']; ?></strong><p><?php echo $r['asignatura']; ?> · <?php echo date('d/m/Y',strtotime($r['fecha'])); ?> · <?php echo substr($r['hora_inicio'],0,5); ?></p><small>Profesor: <?php echo $r['profesor_nombre'] . ' ' . $r['profesor_apellidos']; ?></small></div>
                        <form method="post" action="horarios.php"><input type="hidden" name="reserva_id" value="<?php echo $r['reserva_id']; ?>"><button class="boton-borrar" type="submit" name="cancelar">Cancelar</button></form>
                    </article>
                <?php } ?>
            <?php } ?>
        </section>
    <?php } ?>
</main>
</body>
</html>
