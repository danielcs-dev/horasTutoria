<?php
require_once '../modelo/conexion.php';
require_once '../modelo/horarioModelo.php';

session_start();

if(!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$mensaje = "";
$rol = $_SESSION['usuario_rol'];
$usuario_id = $_SESSION['usuario_id'];
$horarioEditar = null;

if(isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}

// Acciones del profesor.
if($rol == 'profesor') {
    if(isset($_POST['publicar'])) {
        try {
            crearHorario($_POST, $usuario_id);
            $_SESSION['mensaje'] = "Horario publicado correctamente.";
        }
        catch(PDOException $e) {
            $_SESSION['mensaje'] = "No se ha podido publicar el horario.";
        }
        header('Location: horarios.php');
        exit;
    }

    if(isset($_POST['actualizar'])) {
        actualizarHorario($_POST, $usuario_id);
        $_SESSION['mensaje'] = "Horario actualizado correctamente.";
        header('Location: horarios.php');
        exit;
    }

    if(isset($_POST['borrar'])) {
        borrarHorario($_POST['id'], $usuario_id);
        $_SESSION['mensaje'] = "Horario eliminado.";
        header('Location: horarios.php');
        exit;
    }

    if(isset($_GET['editar'])) {
        $horarioEditar = buscarHorarioProfesor($_GET['editar'], $usuario_id);
    }

    $horarios = listarHorariosProfesor($usuario_id);
    $reservas = [];
}
else {
    if(isset($_POST['reservar'])) {
        $_SESSION['mensaje'] = reservarHorario($_POST['horario_id'], $usuario_id);
        header('Location: horarios.php');
        exit;
    }

    if(isset($_POST['cancelar'])) {
        cancelarReserva($_POST['reserva_id'], $usuario_id);
        $_SESSION['mensaje'] = "Reserva cancelada.";
        header('Location: horarios.php');
        exit;
    }

    $horarios = listarHorariosDisponibles();
    $reservas = listarReservasAlumno($usuario_id);
}

require '../vista/horarios.php';
