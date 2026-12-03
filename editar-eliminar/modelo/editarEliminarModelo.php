<?php
// =====================================================================
// editar-eliminar/modelo/editarEliminarModelo.php   (MODELO)
// SQL de la tabla "horarios" para buscar, editar y borrar.
// Las funciones NO controlan errores: lo hace el controlador.
// =====================================================================

// Busca un horario que pertenezca al profesor.
function buscarHorarioProfesor($id, $profesor_id) {
    $conexion = conectar();
    $consulta = $conexion->prepare("SELECT * FROM horarios WHERE id = ? AND profesor_id = ?");
    $consulta->execute([$id, $profesor_id]);
    return $consulta->fetch(PDO::FETCH_ASSOC);
}

// Actualiza un horario (solo si pertenece al profesor).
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
