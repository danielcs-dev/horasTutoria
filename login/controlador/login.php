<?php
// =====================================================================
// controlador/login.php   (CONTROLADOR del login)
// El navegador abre ESTE archivo. Aquí va la lógica, sin HTML.
//
// ORDEN:
//   PASO 1: cargar el modelo y abrir la sesión
//   PASO 2: mensaje que viene de otra página
//   PASO 3: si se envió el formulario, comprobar el login
//   PASO 4: mostrar la VISTA
// =====================================================================

// ---------- PASO 1: MODELO Y SESIÓN ----------
require_once '../../comun/conexion.php';       // la función conectar()
require_once '../modelo/Usuario.php';        // la clase Usuario
require_once '../modelo/usuarioModelo.php';  // las funciones del SQL de usuarios
session_start();  // abre la sesión

// ---------- PASO 2: MENSAJE ----------
$mensaje = "";  // vacío por defecto
if(isset($_SESSION['mensaje'])) {  // ¿hay un mensaje guardado? (lo deja el registro)
    $mensaje = $_SESSION['mensaje'];  // lo copiamos
    unset($_SESSION['mensaje']);  // lo borramos para que salga solo una vez
}

// ---------- PASO 3: COMPROBAR EL LOGIN ----------
if(isset($_POST['login'])) {  // ¿se pulsó el botón name='login'?

    try {  // intenta; si algo falla, salta al catch

        // pedimos al MODELO el usuario con ese email (objeto Usuario, o false)
        $usuario = buscarUsuarioPorEmail($_POST['email']);

        // ¿existe el usuario Y el password escrito coincide con el hash guardado?
        if($usuario && password_verify($_POST['password'], $usuario->getPassword())) {

            // Login correcto: guardamos en la sesión QUIÉN es
            $_SESSION['usuario_id'] = $usuario->getId();
            $_SESSION['usuario_nombre'] = $usuario->getNombre();
            $_SESSION['usuario_rol'] = $usuario->getRol();

            header('Location: ../../horarios/controlador/horarios.php');  // vamos a la primera página
            exit;  // paramos el script
        }
        else {
            // Mismo mensaje si falla el email o el password (no damos pistas)
            $mensaje = "Email o password incorrectos.";
        }
    }
    catch(PDOException $e) {  // si falla la conexión o la consulta
        $mensaje = "Error: No se puede conectar con la base de datos.";
    }
}

// ---------- PASO 4: VISTA ----------
// Mostramos el HTML (la vista usa la variable $mensaje)
require '../vista/login.php';
