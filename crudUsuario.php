<?php
$soloAdmin = true;
require_once "conexion.php";
require_once "encabezado.php";

function imprime($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

$mensaje = "";

// Variables para precargar el formulario al editar
$idEditar = 0;
$nombreEditar = "";
$usuarioEditar = "";
$rolEditar = "Cajero";
$estadoEditar = "ACTIVO";

// 1. Código para Insertar, Actualizar y Eliminar (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "eliminar") {
        $idEliminar = (int) ($_POST["id_usuario"] ?? 0);
        if ($idEliminar > 0) {
            try {
                $sql = "DELETE FROM usuarios WHERE id_usuario = ?";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param("i", $idEliminar);
                $stmt->execute();
                $mensaje = "Usuario eliminado correctamente.";
                $stmt->close();
            } catch (mysqli_sql_exception $e) {
                $mensaje = "No fue posible eliminar el usuario.";
            }
        }
    } elseif ($accion === "guardar") {
        $idUsuario = (int) ($_POST["id_usuario"] ?? 0);
        $nombre = trim($_POST["nombre"] ?? "");
        $usuario = trim($_POST["usuario"] ?? "");
        $password = $_POST["password"] ?? "";
        $rol = $_POST["rol"] ?? "Cajero";
        $estado = $_POST["estado"] ?? "ACTIVO";

        if ($nombre === "" || $usuario === "") {
            $mensaje = "Nombre y usuario son obligatorios.";
        } elseif ($idUsuario === 0 && strlen($password) < 8) {
            $mensaje = "La contraseña debe tener al menos 8 caracteres.";
        } elseif ($idUsuario > 0 && $password !== "" && strlen($password) < 8) {
            $mensaje = "La nueva contraseña debe tener al menos 8 caracteres.";
        } else {
            try {
                if ($idUsuario > 0) {
                    if ($password !== "") {
                        $sql = "UPDATE usuarios SET nombre = ?, usuario = ?, password = ?, rol = ?, estado = ? WHERE id_usuario = ?";
                        $stmt = $conexion->prepare($sql);
                        $stmt->bind_param("sssssi", $nombre, $usuario, $password, $rol, $estado, $idUsuario);
                    } else {
                        $sql = "UPDATE usuarios SET nombre = ?, usuario = ?, rol = ?, estado = ? WHERE id_usuario = ?";
                        $stmt = $conexion->prepare($sql);
                        $stmt->bind_param("ssssi", $nombre, $usuario, $rol, $estado, $idUsuario);
                    }
                    $stmt->execute();
                    $mensaje = "Usuario actualizado correctamente.";
                    $stmt->close();
                } else {
                    $sql = "INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (?, ?, ?, ?)";
                    $stmt = $conexion->prepare($sql);
                    $stmt->bind_param("ssss", $nombre, $usuario, $password, $rol);
                    $stmt->execute();
                    $mensaje = "Usuario registrado correctamente.";
                    $stmt->close();
                }
            } catch (mysqli_sql_exception $e) {
                $mensaje = "Error al guardar los datos. Verifique que el usuario no esté duplicado.";
            }
        }
    }
}

// 2. Operación de Edición por GET
if (isset($_GET["editar"])) {
    $idBuscar = (int) $_GET["editar"];
    if ($idBuscar > 0) {
        try {
            $sqlBuscar = "SELECT id_usuario, nombre, usuario, rol, estado FROM usuarios WHERE id_usuario = ?";
            $stmt = $conexion->prepare($sqlBuscar);
            $stmt->bind_param("i", $idBuscar);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($filaEditar = $resultado->fetch_assoc()) {
                $idEditar = (int) $filaEditar["id_usuario"];
                $nombreEditar = $filaEditar["nombre"];
                $usuarioEditar = $filaEditar["usuario"];
                $rolEditar = $filaEditar["rol"];
                $estadoEditar = $filaEditar["estado"];
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $mensaje = "No se pudieron cargar los datos del usuario.";
        }
    }
}

// 3. Consultar todos los registros para la tabla
$usuarios = [];
try {
    $sqlConsulta = "SELECT id_usuario, nombre, usuario, rol, estado FROM usuarios ORDER BY id_usuario DESC";
    $resultado = $conexion->query($sqlConsulta);
    if ($resultado) {
        $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);
    }
} catch (mysqli_sql_exception $e) {
    $mensaje = "Error al cargar la lista de usuarios.";
}
?>

<h2><?= $idEditar > 0 ? "Modificar usuario" : "Registro de usuarios" ?></h2>

<form method="POST" action="crudUsuario.php">
    <input type="hidden" name="accion" value="guardar">
    <input type="hidden" name="id_usuario" value="<?= $idEditar ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= imprime($nombreEditar) ?>" required>
    <br><br>

    <label>Usuario:</label>
    <input type="text" name="usuario" value="<?= imprime($usuarioEditar) ?>" required>
    <br><br>

    <label>Contraseña <?= $idEditar > 0 ? "(dejar en blanco para mantener actual)" : "(mínimo 8 caracteres)" ?>:</label>
    <input type="password" name="password" minlength="8" <?= $idEditar === 0 ? "required" : "" ?>>
    <br><br>

    <label>Rol:</label>
    <select name="rol">
        <option value="Administrador" <?= $rolEditar === "Administrador" ? "selected" : "" ?>>Administrador</option>
        <option value="Cajero" <?= $rolEditar === "Cajero" ? "selected" : "" ?>>Cajero</option>
    </select>
    <br><br>

    <?php if ($idEditar > 0): ?>
        <label>Estado:</label>
        <select name="estado">
            <option value="ACTIVO" <?= $estadoEditar === "ACTIVO" ? "selected" : "" ?>>Activo</option>
            <option value="INACTIVO" <?= $estadoEditar === "INACTIVO" ? "selected" : "" ?>>Inactivo</option>
        </select>
        <br><br>
    <?php endif; ?>

    <button type="submit"><?= $idEditar > 0 ? "Actualizar" : "Registrar" ?></button>
    <?php if ($idEditar > 0): ?>
        <a href="crudUsuario.php">Cancelar</a>
    <?php endif; ?>
</form>

<p><?= imprime($mensaje) ?></p>
<hr>

<h2>Usuarios registrados</h2>
<?php if (count($usuarios) > 0): ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $fila): ?>
                <tr>
                    <td><?= imprime($fila["id_usuario"]) ?></td>
                    <td><?= imprime($fila["nombre"]) ?></td>
                    <td><?= imprime($fila["usuario"]) ?></td>
                    <td><?= imprime($fila["rol"]) ?></td>
                    <td><?= imprime($fila["estado"]) ?></td>
                    <td>
                        <a href="crudUsuario.php?editar=<?= (int) $fila["id_usuario"] ?>" style="text-decoration: none;">
                            <button type="button">Editar</button>
                        </a>

                        <form class="sinEstilo" method="POST" action="crudUsuario.php" style="display:inline;"
                              onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id_usuario" value="<?= (int) $fila["id_usuario"] ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aún no hay usuarios registrados.</p>
<?php endif; ?>

<?php require_once "pie.php"; ?>