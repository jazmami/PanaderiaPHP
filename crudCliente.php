<?php
require_once "conexion.php";
require_once "encabezado.php";

function imprime($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

$mensaje = "";

// Variables para precargar el formulario al editar
$idEditar = 0;
$nombreEditar = "";
$telefonoEditar = "";
$correoEditar = "";
$direccionEditar = "";

// 1. Operaciones POST: Eliminar, Insertar y Actualizar
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    // Eliminar cliente
    if ($accion === "eliminar") {
        $idEliminar = (int) ($_POST["id_cliente"] ?? 0);
        if ($idEliminar > 0) {
            try {
                $sql = "DELETE FROM clientes WHERE id_cliente = ?";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param("i", $idEliminar);
                $stmt->execute();
                $mensaje = "Cliente eliminado correctamente.";
                $stmt->close();
            } catch (mysqli_sql_exception $e) {
                $mensaje = "No fue posible eliminar el cliente.";
            }
        }
    }
    // Guardar (insertar o actualizar)
    elseif ($accion === "guardar") {
        $idCliente = (int) ($_POST["id_cliente"] ?? 0);
        $nombre = trim($_POST["nombre"] ?? "");
        $telefono = trim($_POST["telefono"] ?? "");
        $correo = trim($_POST["correo"] ?? "");
        $direccion = trim($_POST["direccion"] ?? "");

        if ($nombre === "" || $telefono === "") {
            $mensaje = "El nombre y el teléfono del cliente son obligatorios.";
        } else {
            try {
                if ($idCliente > 0) {
                    // Actualizar cliente existente
                    $sql = "UPDATE clientes SET nombre = ?, telefono = ?, correo = ?, direccion = ? WHERE id_cliente = ?";
                    $stmt = $conexion->prepare($sql);
                    $stmt->bind_param("ssssi", $nombre, $telefono, $correo, $direccion, $idCliente);
                    $stmt->execute();
                    $mensaje = "Cliente actualizado correctamente.";
                    $stmt->close();
                } else {
                    // Insertar nuevo cliente
                    $sql = "INSERT INTO clientes (nombre, telefono, correo, direccion) VALUES (?, ?, ?, ?)";
                    $stmt = $conexion->prepare($sql);
                    $stmt->bind_param("ssss", $nombre, $telefono, $correo, $direccion);
                    $stmt->execute();
                    $mensaje = "Cliente registrado correctamente.";
                    $stmt->close();
                }
            } catch (mysqli_sql_exception $e) {
                $mensaje = "Error al guardar los datos del cliente.";
            }
        }
    }
}

// 2. Operación GET: Cargar datos para editar
if (isset($_GET["editar"])) {
    $idBuscar = (int) $_GET["editar"];
    if ($idBuscar > 0) {
        try {
            $sqlBuscar = "SELECT id_cliente, nombre, telefono, correo, direccion FROM clientes WHERE id_cliente = ?";
            $stmt = $conexion->prepare($sqlBuscar);
            $stmt->bind_param("i", $idBuscar);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($filaEditar = $resultado->fetch_assoc()) {
                $idEditar = (int) $filaEditar["id_cliente"];
                $nombreEditar = $filaEditar["nombre"];
                $telefonoEditar = $filaEditar["telefono"];
                $correoEditar = $filaEditar["correo"];
                $direccionEditar = $filaEditar["direccion"];
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $mensaje = "No se pudieron cargar los datos del cliente.";
        }
    }
}

// 3. Consultar todos los clientes
$clientes = [];
try {
    $sqlConsulta = "SELECT id_cliente, nombre, telefono, correo, direccion, fecha_registro FROM clientes ORDER BY id_cliente DESC";
    $resultado = $conexion->query($sqlConsulta);
    if ($resultado) {
        $clientes = $resultado->fetch_all(MYSQLI_ASSOC);
    }
} catch (mysqli_sql_exception $e) {
    $mensaje = "Error al cargar la lista de clientes.";
}
?>

<h2><?= $idEditar > 0 ? "Modificar cliente" : "Registro de clientes" ?></h2>

<form method="POST" action="crudCliente.php">
    <input type="hidden" name="accion" value="guardar">
    <input type="hidden" name="id_cliente" value="<?= $idEditar ?>">

    <label>Nombre completo:</label>
    <input type="text" name="nombre" value="<?= imprime($nombreEditar) ?>" required>
    <br><br>

    <label>Teléfono:</label>
    <input type="text" name="telefono" value="<?= imprime($telefonoEditar) ?>" required>
    <br><br>

    <label>Correo electrónico:</label>
    <input type="email" name="correo" value="<?= imprime($correoEditar) ?>">
    <br><br>

    <label>Dirección de entrega:</label>
    <input type="text" name="direccion" value="<?= imprime($direccionEditar) ?>">
    <br><br>

    <button type="submit"><?= $idEditar > 0 ? "Actualizar" : "Registrar" ?></button>
    <?php if ($idEditar > 0): ?>
        <a href="crudCliente.php">Cancelar</a>
    <?php endif; ?>
</form>

<p><?= imprime($mensaje) ?></p>
<hr>

<h2>Clientes registrados</h2>
<?php if (count($clientes) > 0): ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $fila): ?>
                <tr>
                    <td><?= imprime($fila["id_cliente"]) ?></td>
                    <td><?= imprime($fila["nombre"]) ?></td>
                    <td><?= imprime($fila["telefono"]) ?></td>
                    <td><?= imprime($fila["correo"]) ?></td>
                    <td><?= imprime($fila["direccion"]) ?></td>
                    <td>
                        <a href="crudCliente.php?editar=<?= (int) $fila["id_cliente"] ?>" style="text-decoration: none;">
                            <button type="button">Editar</button>
                        </a>

                        <form class="sinEstilo" method="POST" action="crudCliente.php" style="display:inline;"
                              onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id_cliente" value="<?= (int) $fila["id_cliente"] ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aún no hay clientes registrados.</p>
<?php endif; ?>

<?php require_once "pie.php"; ?>