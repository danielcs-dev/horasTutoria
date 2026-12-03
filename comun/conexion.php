<?php
function conectar() {
    $conexion = new PDO(
        'mysql:host=localhost;dbname=horastutoria;charset=utf8mb4',
        'root',
        'Ciclo2GS'
    );

    return $conexion;
}
