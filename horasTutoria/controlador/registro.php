<?php
require_once '../modelo/conexion.php';
require_once '../modelo/Usuario.php';
require_once '../modelo/usuarioModelo.php';

session_start();

$mensaje = "";

if(isset($_POST['registrar'])) {
    try {
        $usuario = new Usuario();
        $usuario->setApellidos(trim($_POST['apellidos']));
        $usuario->setNombre(trim($_POST['nombre']));
        $usuario->setDni(trim($_POST['dni']));
        $usuario->setEmail(trim($_POST['email']));
        $usuario->setPassword(password_hash($_POST['password'], PASSWORD_DEFAULT));

        crearUsuario($usuario);

        $_SESSION['mensaje'] = "Cuenta creada correctamente. Ya puedes iniciar sesión.";
        header('Location: login.php');
        exit;
    }
    catch(PDOException $e) {
        if(isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
            $mensaje = "Ese email ya está registrado.";
        }
        else {
            $mensaje = "No se ha podido completar el registro.";
        }
    }
}

require '../vista/registro.php';
