<?php
// =====================================================================
// controlador/registro.php   (CONTROLADOR del registro)
//
// ORDEN:
//   PASO 1: cargar el modelo y abrir la sesión
//   PASO 2: si se envió el formulario, crear el usuario
//   PASO 3: mostrar la VISTA
// =====================================================================

// ---------- PASO 1: MODELO Y SESIÓN ----------
require_once '../../comun/conexion.php';       // la función conectar()
require_once '../modelo/Usuario.php';        // la clase Usuario
require_once '../modelo/usuarioModelo.php';  // las funciones del SQL de usuarios
session_start();  // abre la sesión

$mensaje = "";  // vacío por defecto

// ---------- PASO 2: CREAR EL USUARIO ----------
if(isset($_POST['registrar'])) {  // ¿se pulsó el botón name='registrar'?

    try {  // intenta; si algo falla, salta al catch

        // Montamos un objeto Usuario con los datos del formulario
        $usuario = new Usuario();
        $usuario->setApellidos($_POST['apellidos']);
        $usuario->setNombre($_POST['nombre']);
        $usuario->setDni($_POST['dni']);
        $usuario->setEmail($_POST['email']);

        // Encriptamos el password (nunca se guarda en texto plano)
        $usuario->setPassword(password_hash($_POST['password'], PASSWORD_DEFAULT));

        crearUsuario($usuario);  // le pedimos al MODELO que lo guarde

        // Todo bien: dejamos un mensaje en la sesión y vamos al login
        $_SESSION['mensaje'] = "Usuario registrado correctamente. Ya puedes iniciar sesión.";
        header('Location: login.php');
        exit;
    }
    catch(PDOException $e) {  // si algo falló

        // errorInfo[1] es el código de error de MySQL. 1062 = valor duplicado (email repetido)
        if(isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
            $mensaje = "Ese email ya está registrado.";
        }
        else {
            $mensaje = "Error: el usuario no se ha registrado.";
        }
    }
}

// ---------- PASO 3: VISTA ----------
require '../vista/registro.php';
