<?php
// =====================================================================
// modelo/usuarioModelo.php   (MODELO)
// Aquí está TODO el SQL de la tabla usuarios, en forma de funciones.
// Las funciones NO controlan errores: lo hace el controlador con try/catch.
// (Los controladores cargan antes conexion.php y Usuario.php)
// =====================================================================

// ---------- BUSCAR UN USUARIO POR EMAIL (para el login) ----------
// Devuelve un objeto Usuario, o false si no existe
function buscarUsuarioPorEmail($email) {

    $conexion = conectar();  // pedimos la conexión

    // prepara un SELECT que busca por email (el ? es un hueco)
    $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");

    $consulta->execute([$email]);  // rellena el hueco con el email y ejecuta

    // convierte la primera fila en un objeto Usuario (false si no hay ninguna)
    return $consulta->fetchObject('Usuario');
}

// ---------- CREAR UN USUARIO (para el registro) ----------
// Recibe un objeto Usuario que ya lleva el password encriptado
function crearUsuario($usuario) {

    $conexion = conectar();  // pedimos la conexión

    // prepara el INSERT; NULL en id porque es autoincremental; cada ? es un hueco
    $consulta = $conexion->prepare("INSERT INTO usuarios (id, apellidos, nombre, dni, email, password) VALUES (NULL, ?, ?, ?, ?, ?)");

    // rellena los huecos EN ORDEN con los getters del usuario y ejecuta
    $consulta->execute([
        $usuario->getApellidos(),
        $usuario->getNombre(),
        $usuario->getDni(),
        $usuario->getEmail(),
        $usuario->getPassword()
    ]);
}
