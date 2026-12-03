<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar horario | Horas de Tutoría</title>
    <link rel="stylesheet" href="../../comun/css/estilos.css">
</head>
<body class="fondo-panel">
<header class="barra">
    <a class="marca marca-oscura" href="../../horarios/controlador/horarios.php"><span class="marca-icono">H</span> HORAS DE TUTORÍA</a>
    <div class="usuario">
        <span><?php echo $_SESSION['usuario_nombre']; ?> · Profesor</span>
        <a href="../../login/controlador/logout.php">Cerrar sesión</a>
    </div>
</header>

<main class="contenedor">
    <section class="tarjeta formulario-horario formulario-unico">
        <span class="etiqueta">MODIFICAR PUBLICACIÓN</span>
        <h2>Editar horario</h2>
        <form method="post" action="editarEliminar.php">
            <input type="hidden" name="id" value="<?php echo $horarioEditar['id']; ?>">
            <label>Título de la tutoría</label>
            <input type="text" name="titulo" placeholder="Ej. Resolución de dudas" value="<?php echo $horarioEditar['titulo']; ?>" required>
            <label>Asignatura</label>
            <input type="text" name="asignatura" placeholder="Ej. Desarrollo web" value="<?php echo $horarioEditar['asignatura']; ?>" required>
            <div class="fila">
                <div><label>Fecha</label><input type="date" name="fecha" value="<?php echo $horarioEditar['fecha']; ?>" required></div>
                <div><label>Aula</label><input type="text" name="aula" placeholder="Ej. Aula 2.4" value="<?php echo $horarioEditar['aula']; ?>"></div>
            </div>
            <div class="fila">
                <div><label>Hora de inicio</label><input type="time" name="hora_inicio" value="<?php echo $horarioEditar['hora_inicio']; ?>" required></div>
                <div><label>Hora de fin</label><input type="time" name="hora_fin" value="<?php echo $horarioEditar['hora_fin']; ?>" required></div>
            </div>
            <label>Número de plazas</label>
            <input type="number" name="plazas" min="1" value="<?php echo $horarioEditar['plazas']; ?>" required>
            <label>Descripción (opcional)</label>
            <textarea name="descripcion" rows="3" placeholder="Información adicional para los alumnos"><?php echo $horarioEditar['descripcion']; ?></textarea>
            <button type="submit" name="actualizar">Guardar cambios <span>→</span></button>
            <a class="cancelar" href="../../horarios/controlador/horarios.php">Cancelar edición</a>
        </form>

        <form method="post" action="editarEliminar.php">
            <input type="hidden" name="id" value="<?php echo $horarioEditar['id']; ?>">
            <button class="boton-borrar" type="submit" name="borrar">Eliminar horario</button>
        </form>
    </section>
</main>
</body>
</html>
