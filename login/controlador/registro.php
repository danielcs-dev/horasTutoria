<?php
require_once '../modelo/conexion.php';
require_once '../modelo/Usuario.php';
require_once '../modelo/usuarioModelo.php';

session_start();

$mensaje = "";

if(isset($_POST['registrar'])) {
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $dni = strtoupper(trim($_POST['dni']));
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validación de campos
    if($nombre === "" || $apellidos === "" || $dni === "" || $email === "" || $password === "") {
        $mensaje = "Rellena todos los campos.";
    }
    elseif(!preg_match('/^[0-9]{8}[A-Z]$/', $dni)) {
        $mensaje = "El DNI no es válido. Debe tener 8 números y una letra.";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo electrónico no es válido.";
    }
    elseif(strlen($password) < 6) {
        $mensaje = "La contraseña debe tener al menos 6 caracteres.";
    }
    else {
        try {
            $usuario = new Usuario();
            $usuario->setApellidos($apellidos);
            $usuario->setNombre($nombre);
            $usuario->setDni($dni);
            $usuario->setEmail($email);
            $usuario->setPassword(password_hash($password, PASSWORD_DEFAULT));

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
}

require '../vista/registro.php';
