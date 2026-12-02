<?php
// Parte 3 - Carlos (#19): eliminar un horario de la sesión.
// Supone que los horarios están guardados en $_SESSION['horarios']
// y que cada horario tiene una clave 'id' o 'id_horario'.

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header('Location: ../vista/horarios.php');
    exit;
}

$idEliminar = (string) $_POST['id'];

if (!isset($_SESSION['horarios']) || !is_array($_SESSION['horarios'])) {
    $_SESSION['mensaje'] = 'No hay horarios para eliminar.';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: ../vista/horarios.php');
    exit;
}

$encontrado = false;

foreach ($_SESSION['horarios'] as $indice => $horario) {
    if (!is_array($horario)) {
        continue;
    }

    $idHorario = $horario['id'] ?? $horario['id_horario'] ?? null;

    if ($idHorario !== null && (string) $idHorario === $idEliminar) {
        unset($_SESSION['horarios'][$indice]);
        $encontrado = true;
        break;
    }
}

if ($encontrado) {
    // Reindexa el array para mantener índices consecutivos.
    $_SESSION['horarios'] = array_values($_SESSION['horarios']);
    $_SESSION['mensaje'] = 'Horario eliminado correctamente.';
    $_SESSION['tipo_mensaje'] = 'exito';
} else {
    $_SESSION['mensaje'] = 'El horario que quieres eliminar no existe.';
    $_SESSION['tipo_mensaje'] = 'error';
}

header('Location: ../vista/horarios.php');
exit;
