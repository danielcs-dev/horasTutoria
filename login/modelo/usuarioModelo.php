<?php

// BUSCAR UN USUARIO POR EMAIL
function buscarUsuarioPorEmail($email) {
    $conexion = conectar();

    $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $consulta->execute([$email]);

    return $consulta->fetchObject('Usuario');
}

// CREAR UN USUARIO
function crearUsuario($usuario) {
    $conexion = conectar();

    $consulta = $conexion->prepare(
        "INSERT INTO usuarios (apellidos, nombre, dni, email, password)
         VALUES (?, ?, ?, ?, ?)"
    );

    $consulta->execute([
        $usuario->getApellidos(),
        $usuario->getNombre(),
        $usuario->getDni(),
        $usuario->getEmail(),
        $usuario->getPassword()
    ]);
}
