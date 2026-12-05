<?php
require_once("encabezado.php");
?>

<h1>Bienvenido al sistema</h1>
<p>Selecciona una opción del menú o de las tarjetas para comenzar a trabajar.</p>

<div class="tarjetas">
  <?php if ($rolActivo === "Administrador"): ?>
        <a href="crudUsuario.php" class="tarjeta" style="text-decoration: none; color: inherit;">
            <h3>Usuarios</h3>
            <span style="font-size: 40px;">&nbsp;&nbsp; &#128104; &#128105;</span>
            <p>Administrar usuarios de la panadería.</p>
        </a>
    <?php endif; ?>
    <a href="crudProducto.php" class="tarjeta" style="text-decoration: none; color: inherit;">
        <h3>Productos</h3>
        <span style="font-size: 40px;">&nbsp;&nbsp; &#129360; &#129391;</span>
        <p>Administrar productos de panadería.</p>
    </a>
    <a href="crudCliente.php" class="tarjeta" style="text-decoration: none; color: inherit;">
        <h3>Clientes</h3>
        <span style="font-size: 40px;">&nbsp;&nbsp; &#128106;</span>
        <p>Registrar y consultar clientes.</p>
    </a>
    <a href="#" class="tarjeta" style="text-decoration: none; color: inherit;">
        <h3>Ventas</h3>
        <span style="font-size: 40px;">&nbsp;&nbsp; &#128181; &#128179;</span>
        <p>Controlar ventas.</p>
    </a>
</div>

<?php
require_once("pie.php");
?>