<?php
session_start();
require_once("construye_URL.php");

// Limpiando los valores de sesión
$_SESSION = [];

// Destruyendo la sesión
session_destroy();

// Regresando al login una vez que se cierra la sesión
$url = $protocolo . $dominio . $carpeta . "/login.php";
header("Location: $url");
exit();
?>