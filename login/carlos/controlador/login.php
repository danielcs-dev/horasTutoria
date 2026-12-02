<?php
require_once '../modelo/conexion.php';
require_once '../modelo/Usuario.php';
require_once '../modelo/usuarioModelo.php';

session_start();

$mensaje = "";
$tipoMensaje = "error";
$logueado = false;

// Mensaje de éxito que llega desde el registro
if(isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipoMensaje = "exito";
    unset($_SESSION['mensaje']);
}

if(isset($_SESSION['usuario_id'])) {
    $logueado = true;
}

if(isset($_POST['login'])) {
    $mensaje = "";
    $tipoMensaje = "error";
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validación de campos
    if($email === "" || $password === "") {
        $mensaje = "Rellena todos los campos.";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo electrónico no es válido.";
    }
    else {
        try {
            $usuario = buscarUsuarioPorEmail($email);

            if($usuario && password_verify($password, $usuario->getPassword())) {
                $_SESSION['usuario_id'] = $usuario->getId();
                $_SESSION['usuario_nombre'] = $usuario->getNombre();

                $logueado = true;
            }
            else {
                $mensaje = "El email o la contraseña no son correctos.";
            }
        }
        catch(PDOException $e) {
            $mensaje = "No se ha podido conectar con la base de datos.";
        }
    }
}

require '../vista/login.php';
