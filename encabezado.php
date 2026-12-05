<?php
session_start();
require_once("construye_URL.php");

if (!isset($_SESSION["id_usuario"])) {
    $url = $protocolo . $dominio . $carpeta . "/login.php";
    header("Location: $url");
    exit();
} else {
    $usuarioActivo = $_SESSION["user"];
    $rolActivo = $_SESSION["rol"];
}
//Bloqueo de acceso a usuarios que no sean administradores
if (isset($soloAdmin) && $soloAdmin === true && $rolActivo !== "Administrador") {
    $url = $protocolo . $dominio . $carpeta . "/panel.php";
    header("Location: $url");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal Panadería El Trigo</title>
    <link rel="stylesheet" href="css/estiloPanaderia.css">
    <link rel="stylesheet" href="css/estiloAplicacion.css">
</head>
<body>
    <div class="contenedor">
        <!-- BARRA LATERAL -->
        <aside class="sidebar">
            <h2>
                <span style="font-size: 30px;">&#129360;</span> El trigo
                <span style="font-size: 30px;">&#129391;</span>
            </h2>
            <nav>
                <a href="panel.php" data-seccion="Inicio">Inicio</a>
                <?php if ($rolActivo === "Administrador"): ?>
                <a href="crudUsuario.php" data-seccion="Usuarios">Usuarios</a>
                <?php endif; ?>
                <a href="crudProducto.php" data-seccion="Productos">Productos</a>
                <a href="crudCliente.php" data-seccion="Clientes">Clientes</a>
                <a href="#" data-seccion="Ventas">Ventas</a>
                <a href="#" data-seccion="Inventario">Inventario</a>
                <a href="#" data-seccion="Reportes">Reportes</a>
            </nav>
        </aside>

        <!-- CONTENIDO -->
        <div class="contenido">
            <!-- BARRA SUPERIOR -->
            <header class="barra-superior">
                <h2 id="titulo">Panel principal</h2>
                <div class="usuario">
                    <span id="nombreUsuario">
                        <span style="font-size: 30px;">&#128102;</span>
                        <?php echo "Usuario: " . $usuarioActivo; ?> &nbsp;&nbsp;&nbsp;&nbsp;
                        <span style="font-size: 30px;">&#128110;</span>
                        <?php echo "Rol: " . $rolActivo; ?> &nbsp;&nbsp;
                    </span>
                    <form class="sinEstilo" action="cerrarSesion.php" method="post">
                        <button type="submit" class="cerrar" id="btnCerrar">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </header>

            <!-- ÁREA DE TRABAJO -->
            <main class="principal">