<?php
// =====================================================================
// editar-eliminar/controlador/editarEliminar.php   (CONTROLADOR)
// Solo para profesores. Sirve para:
//   - mostrar el formulario de edición   (GET  ?editar=ID)
//   - guardar los cambios               (POST actualizar)
//   - borrar un horario                 (POST borrar)
//
// ORDEN:
//   PASO 1: cargar conexión, modelo y abrir la sesión
//   PASO 2: comprobar sesión y rol
//   PASO 3: acciones (actualizar, borrar)
//   PASO 4: mostrar la VISTA del formulario de edición
// =====================================================================

// ---------- PASO 1: CONEXIÓN, MODELO Y SESIÓN ----------
require_once '../../comun/conexion.php';            // la función conectar()
require_once '../modelo/editarEliminarModelo.php';  // las funciones del SQL de editar/borrar
session_start();

$vistaHorarios = '../../horarios/controlador/horarios.php';

// ---------- PASO 2: ¿HAY SESIÓN Y ES PROFESOR? ----------
if(!isset($_SESSION['usuario_id'])) {
    header('Location: ../../login/controlador/login.php');
    exit;
}
if($_SESSION['usuario_rol'] != 'profesor') {
    header('Location: ' . $vistaHorarios);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// ---------- PASO 3: ACCIONES ----------

// Guardar los cambios del horario
if(isset($_POST['actualizar'])) {
    actualizarHorario($_POST, $usuario_id);
    $_SESSION['mensaje'] = "Horario actualizado correctamente.";
    header('Location: ' . $vistaHorarios);
    exit;
}

// Borrar el horario
if(isset($_POST['borrar'])) {
    borrarHorario($_POST['id'], $usuario_id);
    $_SESSION['mensaje'] = "Horario eliminado.";
    header('Location: ' . $vistaHorarios);
    exit;
}

// Mostrar el formulario de edición: buscamos el horario del profesor
if(isset($_GET['editar'])) {
    $horarioEditar = buscarHorarioProfesor($_GET['editar'], $usuario_id);

    if(!$horarioEditar) {
        $_SESSION['mensaje'] = "No se ha encontrado el horario.";
        header('Location: ' . $vistaHorarios);
        exit;
    }
}
else {
    // Si entran sin ?editar=ID, volvemos al panel
    header('Location: ' . $vistaHorarios);
    exit;
}

// ---------- PASO 4: VISTA ----------
require '../vista/editarEliminar.php';
