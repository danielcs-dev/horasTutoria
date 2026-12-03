<?php
// =====================================================================
// horarios/controlador/horarios.php   (CONTROLADOR de la página principal)
// El navegador abre ESTE archivo. Aquí va la lógica, sin HTML.
//
// ORDEN:
//   PASO 1: cargar conexión, modelo y abrir la sesión
//   PASO 2: comprobar que hay sesión iniciada
//   PASO 3: mensaje que viene de otra página
//   PASO 4: acciones (publicar, reservar, cancelar) y datos para la vista
//   PASO 5: mostrar la VISTA
//
// Las acciones de EDITAR y BORRAR horarios están en ../../editar-eliminar/
// =====================================================================

// ---------- PASO 1: CONEXIÓN, MODELO Y SESIÓN ----------
require_once '../../comun/conexion.php';   // la función conectar()
require_once '../modelo/horarioModelo.php'; // las funciones del SQL de horarios
session_start();

// ---------- PASO 2: ¿HAY SESIÓN? ----------
if(!isset($_SESSION['usuario_id'])) {
    header('Location: ../../login/controlador/login.php');
    exit;
}

$mensaje = "";
$rol = $_SESSION['usuario_rol'];
$usuario_id = $_SESSION['usuario_id'];

// ---------- PASO 3: MENSAJE ----------
if(isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}

// ---------- PASO 4: ACCIONES Y DATOS ----------
if($rol == 'profesor') {

    // Publicar un horario nuevo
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

    $horarios = listarHorariosProfesor($usuario_id);
    $reservas = [];
}
else {
    // Reservar una plaza
    if(isset($_POST['reservar'])) {
        $_SESSION['mensaje'] = reservarHorario($_POST['horario_id'], $usuario_id);
        header('Location: horarios.php');
        exit;
    }

    // Cancelar una reserva
    if(isset($_POST['cancelar'])) {
        cancelarReserva($_POST['reserva_id'], $usuario_id);
        $_SESSION['mensaje'] = "Reserva cancelada.";
        header('Location: horarios.php');
        exit;
    }

    $horarios = listarHorariosDisponibles();
    $reservas = listarReservasAlumno($usuario_id);
}

// ---------- PASO 5: VISTA ----------
require '../vista/horarios.php';
