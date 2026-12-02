<?php
session_start();

$mensaje = "";
$tipoMensaje = "error";

$diasPermitidos = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"];

// Valores del formulario y modo edición
$editando = false;
$idEditar = "";
$valorDia = "";
$valorInicio = "";
$valorFin = "";

// Los horarios se guardan en memoria (sesión)
if(!isset($_SESSION['horarios'])) {
    $_SESSION['horarios'] = [];
}

// Mensaje de éxito tras publicar o editar
if(isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipoMensaje = "exito";
    unset($_SESSION['mensaje']);
}

// Validar los datos de un horario. Devuelve el error o "" si todo está bien
function validarHorario($dia, $horaInicio, $horaFin, $diasPermitidos) {
    $formatoHora = '/^([01][0-9]|2[0-3]):[0-5][0-9]$/';

    if($dia === "" || $horaInicio === "" || $horaFin === "") {
        return "Rellena todos los campos.";
    }
    if(!in_array($dia, $diasPermitidos)) {
        return "El día seleccionado no es válido.";
    }
    if(!preg_match($formatoHora, $horaInicio) || !preg_match($formatoHora, $horaFin)) {
        return "El formato de la hora no es válido.";
    }
    if($horaFin <= $horaInicio) {
        return "La hora de fin debe ser posterior a la hora de inicio.";
    }
    return "";
}

// Comprobar si ya existe el mismo horario (se ignora el que se está editando)
function horarioRepetido($dia, $horaInicio, $horaFin, $idIgnorar = "") {
    foreach($_SESSION['horarios'] as $horario) {
        if($horario['id'] !== $idIgnorar &&
           $horario['dia'] === $dia &&
           $horario['hora_inicio'] === $horaInicio &&
           $horario['hora_fin'] === $horaFin) {
            return true;
        }
    }
    return false;
}

// Entrar en modo edición: ?editar=ID
if(isset($_GET['editar'])) {
    $encontrado = false;

    foreach($_SESSION['horarios'] as $horario) {
        if($horario['id'] === $_GET['editar']) {
            $editando = true;
            $encontrado = true;
            $idEditar = $horario['id'];
            $valorDia = $horario['dia'];
            $valorInicio = $horario['hora_inicio'];
            $valorFin = $horario['hora_fin'];
        }
    }

    if(!$encontrado) {
        $mensaje = "El horario que quieres editar no existe.";
    }
}

// Publicar un horario nuevo
if(isset($_POST['publicar'])) {
    $dia = trim($_POST['dia']);
    $horaInicio = trim($_POST['hora_inicio']);
    $horaFin = trim($_POST['hora_fin']);

    $error = validarHorario($dia, $horaInicio, $horaFin, $diasPermitidos);

    if($error !== "") {
        $mensaje = $error;
        $valorDia = $dia;
        $valorInicio = $horaInicio;
        $valorFin = $horaFin;
    }
    elseif(horarioRepetido($dia, $horaInicio, $horaFin)) {
        $mensaje = "Ese horario ya está publicado.";
        $valorDia = $dia;
        $valorInicio = $horaInicio;
        $valorFin = $horaFin;
    }
    else {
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

// Guardar los cambios de un horario editado
if(isset($_POST['guardar_cambios'])) {
    $id = $_POST['id'];
    $dia = trim($_POST['dia']);
    $horaInicio = trim($_POST['hora_inicio']);
    $horaFin = trim($_POST['hora_fin']);

    $error = validarHorario($dia, $horaInicio, $horaFin, $diasPermitidos);

    if($error === "" && horarioRepetido($dia, $horaInicio, $horaFin, $id)) {
        $error = "Ese horario ya está publicado.";
    }

    if($error !== "") {
        // Se vuelve al modo edición con los datos escritos
        $mensaje = $error;
        $editando = true;
        $idEditar = $id;
        $valorDia = $dia;
        $valorInicio = $horaInicio;
        $valorFin = $horaFin;
    }
    else {
        foreach($_SESSION['horarios'] as $posicion => $horario) {
            if($horario['id'] === $id) {
                $_SESSION['horarios'][$posicion]['dia'] = $dia;
                $_SESSION['horarios'][$posicion]['hora_inicio'] = $horaInicio;
                $_SESSION['horarios'][$posicion]['hora_fin'] = $horaFin;
            }
        }

        $_SESSION['mensaje'] = "Horario actualizado correctamente.";
        header('Location: horarios.php');
        exit;
    }
}

$horarios = $_SESSION['horarios'];

require '../vista/horarios.php';
