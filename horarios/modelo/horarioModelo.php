<?php

// Devuelve los horarios publicados por un profesor.
function listarHorariosProfesor($profesor_id) {
    $conexion = conectar();
    $consulta = $conexion->prepare("SELECT * FROM horarios WHERE profesor_id = ? ORDER BY fecha, hora_inicio");
    $consulta->execute([$profesor_id]);
    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

// Devuelve los horarios que todavía están disponibles para reservar.
function listarHorariosDisponibles() {
    $conexion = conectar();
    $consulta = $conexion->query(
        "SELECT h.*, u.nombre AS profesor_nombre, u.apellidos AS profesor_apellidos,
        (h.plazas - (SELECT COUNT(*) FROM reservas r WHERE r.horario_id = h.id)) AS plazas_libres
        FROM horarios h
        INNER JOIN usuarios u ON h.profesor_id = u.id
        WHERE h.estado = 'disponible' AND h.fecha >= CURDATE()
        ORDER BY h.fecha, h.hora_inicio"
    );
    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

// Devuelve las reservas que ha realizado un alumno.
function listarReservasAlumno($alumno_id) {
    $conexion = conectar();
    $consulta = $conexion->prepare(
        "SELECT r.id AS reserva_id, h.*, u.nombre AS profesor_nombre, u.apellidos AS profesor_apellidos
        FROM reservas r
        INNER JOIN horarios h ON r.horario_id = h.id
        INNER JOIN usuarios u ON h.profesor_id = u.id
        WHERE r.alumno_id = ?
        ORDER BY h.fecha, h.hora_inicio"
    );
    $consulta->execute([$alumno_id]);
    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

// Guarda un horario nuevo.
function crearHorario($datos, $profesor_id) {
    $conexion = conectar();
    $consulta = $conexion->prepare(
        "INSERT INTO horarios (profesor_id, titulo, asignatura, fecha, hora_inicio, hora_fin, aula, descripcion, plazas)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $consulta->execute([
        $profesor_id, $datos['titulo'], $datos['asignatura'], $datos['fecha'],
        $datos['hora_inicio'], $datos['hora_fin'], $datos['aula'],
        $datos['descripcion'], $datos['plazas']
    ]);
}

// Busca un horario que pertenezca al profesor.
function buscarHorarioProfesor($id, $profesor_id) {
    $conexion = conectar();
    $consulta = $conexion->prepare("SELECT * FROM horarios WHERE id = ? AND profesor_id = ?");
    $consulta->execute([$id, $profesor_id]);
    return $consulta->fetch(PDO::FETCH_ASSOC);
}

// Actualiza un horario.
function actualizarHorario($datos, $profesor_id) {
    $conexion = conectar();
    $consulta = $conexion->prepare(
        "UPDATE horarios SET titulo=?, asignatura=?, fecha=?, hora_inicio=?, hora_fin=?, aula=?, descripcion=?, plazas=?
        WHERE id=? AND profesor_id=?"
    );
    $consulta->execute([
        $datos['titulo'], $datos['asignatura'], $datos['fecha'], $datos['hora_inicio'],
        $datos['hora_fin'], $datos['aula'], $datos['descripcion'], $datos['plazas'],
        $datos['id'], $profesor_id
    ]);
}

// Elimina un horario si pertenece al profesor.
function borrarHorario($id, $profesor_id) {
    $conexion = conectar();
    $consulta = $conexion->prepare("DELETE FROM horarios WHERE id = ? AND profesor_id = ?");
    $consulta->execute([$id, $profesor_id]);
}

// Reserva una plaza para el alumno. No permite duplicados ni superar las plazas.
function reservarHorario($horario_id, $alumno_id) {
    $conexion = conectar();
    $conexion->beginTransaction();

    try {
        $consulta = $conexion->prepare("SELECT plazas, estado FROM horarios WHERE id = ? FOR UPDATE");
        $consulta->execute([$horario_id]);
        $horario = $consulta->fetch(PDO::FETCH_ASSOC);

        if(!$horario || $horario['estado'] != 'disponible') {
            $conexion->rollBack();
            return "Este horario ya no está disponible.";
        }

        $consulta = $conexion->prepare("SELECT COUNT(*) FROM reservas WHERE horario_id = ?");
        $consulta->execute([$horario_id]);
        $ocupadas = $consulta->fetchColumn();

        if($ocupadas >= $horario['plazas']) {
            $conexion->rollBack();
            return "No quedan plazas disponibles.";
        }

        $consulta = $conexion->prepare("INSERT INTO reservas (horario_id, alumno_id) VALUES (?, ?)");
        $consulta->execute([$horario_id, $alumno_id]);
        $conexion->commit();
        return "Reserva realizada correctamente.";
    }
    catch(PDOException $e) {
        if($conexion->inTransaction()) {
            $conexion->rollBack();
        }
        if(isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
            return "Ya tienes una reserva para este horario.";
        }
        return "No se ha podido realizar la reserva.";
    }
}

// Cancela una reserva del alumno.
function cancelarReserva($reserva_id, $alumno_id) {
    $conexion = conectar();
    $consulta = $conexion->prepare("DELETE FROM reservas WHERE id = ? AND alumno_id = ?");
    $consulta->execute([$reserva_id, $alumno_id]);
}
