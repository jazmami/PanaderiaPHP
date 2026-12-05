<?php
$servername = "localhost";
$dbname = "panaderia";
$username = "root";
$password = "";

try {
    $conexion = new mysqli($servername, $username, $password, $dbname, 3306);
    if ($conexion->connect_error) {
        die("Fallo la conexión a causa: " . $conexion->connect_error);
    }
    // Descomenta la siguiente línea solo mientras pruebas probarConexion.php:
    // echo "conexión exitosa";
} catch (Exception $e) {
    die("No fue posible conectar con la base de datos: " . $e->getMessage());
}
?>