<?php
session_start();

$mensaje = "";
$tipoMensaje = "error";

$diasPermitidos = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"];

// Los horarios se guardan en memoria (sesión)
if(!isset($_SESSION['horarios'])) {
    $_SESSION['horarios'] = [];
}

// Mensaje de éxito tras publicar
if(isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipoMensaje = "exito";
    unset($_SESSION['mensaje']);
}

if(isset($_POST['publicar'])) {
    $dia = trim($_POST['dia']);
    $horaInicio = trim($_POST['hora_inicio']);
    $horaFin = trim($_POST['hora_fin']);

    // Validación de campos
    if($dia === "" || $horaInicio === "" || $horaFin === "") {
        $mensaje = "Rellena todos los campos.";
    }
    elseif(!in_array($dia, $diasPermitidos)) {
        $mensaje = "El día seleccionado no es válido.";
    }
    elseif(!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $horaInicio) ||
           !preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $horaFin)) {
        $mensaje = "El formato de la hora no es válido.";
    }
    elseif($horaFin <= $horaInicio) {
        $mensaje = "La hora de fin debe ser posterior a la hora de inicio.";
    }
    else {
        // Comprobar que no exista ya el mismo horario
        $repetido = false;
        foreach($_SESSION['horarios'] as $horario) {
            if($horario['dia'] === $dia && $horario['hora_inicio'] === $horaInicio && $horario['hora_fin'] === $horaFin) {
                $repetido = true;
            }
        }

        if($repetido) {
            $mensaje = "Ese horario ya está publicado.";
        }
        else {
            // Guardar el horario en memoria
            $_SESSION['horarios'][] = [
                'id' => uniqid(),
                'dia' => $dia,
                'hora_inicio' => $horaInicio,
                'hora_fin' => $horaFin
            ];

            $_SESSION['mensaje'] = "Horario publicado correctamente.";
            header('Location: horarios.php');
            exit;
        }
    }
}

$horarios = $_SESSION['horarios'];

require '../vista/horarios.php';
