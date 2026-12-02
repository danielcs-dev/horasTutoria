<?php
require_once '../modelo/conexion.php';
require_once '../modelo/Usuario.php';
require_once '../modelo/usuarioModelo.php';

session_start();

$mensaje = "";
$logueado = false;

if(isset($_SESSION['usuario_id'])) {
    $logueado = true;
}

if(isset($_POST['login'])) {
    try {
        $usuario = buscarUsuarioPorEmail($_POST['email']);

        if($usuario && password_verify($_POST['password'], $usuario->getPassword())) {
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

require '../vista/login.php';
