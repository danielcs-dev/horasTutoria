<?php
// =====================================================================
// controlador/logout.php   (CONTROLADOR del logout)
// Cierra la sesión. No tiene vista: abre, destruye y redirige.
// =====================================================================

session_start();  // abre la sesión (hay que abrirla para poder destruirla)

session_destroy();  // borra todos los datos de la sesión (usuario_id, usuario_nombre...)

header('Location: login.php');  // vamos al login

exit;  // paramos el script
