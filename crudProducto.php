<?php
require_once "conexion.php";
require_once "encabezado.php";

function imprime($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

$mensaje = "";

// Variables para precargar el formulario al editar
$idEditar = 0;
$nombreEditar = "";
$descripcionEditar = "";
$precioEditar = "";
$cantidadEditar = "";
$imagenEditar = "";

// 1. Operaciones POST: Eliminar, Insertar y Actualizar
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    // Eliminar producto
    if ($accion === "eliminar") {
        $idEliminar = (int) ($_POST["id_producto"] ?? 0);
        if ($idEliminar > 0) {
            try {
                $sql = "DELETE FROM productos WHERE id_producto = ?";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param("i", $idEliminar);
                $stmt->execute();
                $mensaje = "Producto eliminado correctamente.";
                $stmt->close();
            } catch (mysqli_sql_exception $e) {
                $mensaje = "No fue posible eliminar el producto.";
            }
        }
    }
    // Guardar (insertar o actualizar)
    elseif ($accion === "guardar") {
        $idProducto = (int) ($_POST["id_producto"] ?? 0);
        $nombre = trim($_POST["nombre"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");
        $precio = (float) ($_POST["precio"] ?? 0);
        $cantidad = (int) ($_POST["cantidad"] ?? 0);
        $imagenActual = trim($_POST["imagen_actual"] ?? "");
        $nombreImagen = $imagenActual;

        // Procesar subida de imagen si se seleccionó un archivo
        if (isset($_FILES["archivo_imagen"]) && $_FILES["archivo_imagen"]["error"] === UPLOAD_ERR_OK) {
            $nombreArchivo = basename($_FILES["archivo_imagen"]["name"]);
            $rutaDestino = "img/" . $nombreArchivo;
            if (move_uploaded_file($_FILES["archivo_imagen"]["tmp_name"], $rutaDestino)) {
                $nombreImagen = $nombreArchivo;
            }
        }

        if ($nombre === "" || $precio <= 0 || $cantidad < 0) {
            $mensaje = "Nombre, precio mayor a 0 y cantidad válida son obligatorios.";
        } elseif ($idProducto === 0 && $nombreImagen === "") {
            $mensaje = "Selecciona una imagen para registrar el producto.";
        } else {
            try {
                if ($idProducto > 0) {
                    // Actualizar producto existente
                    $sql = "UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, cantidad = ?, imagen = ? WHERE id_producto = ?";
                    $stmt = $conexion->prepare($sql);
                    $stmt->bind_param("ssdisi", $nombre, $descripcion, $precio, $cantidad, $nombreImagen, $idProducto);
                    $stmt->execute();
                    $mensaje = "Producto actualizado correctamente.";
                    $stmt->close();
                } else {
                    // Insertar nuevo producto
                    $sql = "INSERT INTO productos (nombre, descripcion, precio, cantidad, imagen) VALUES (?, ?, ?, ?, ?)";
                    $stmt = $conexion->prepare($sql);
                    $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $cantidad, $nombreImagen);
                    $stmt->execute();
                    $mensaje = "Producto registrado correctamente.";
                    $stmt->close();
                }
            } catch (mysqli_sql_exception $e) {
                $mensaje = "Error al guardar los datos del producto.";
            }
        }
    }
}

// 2. Operación GET: Cargar datos para editar
if (isset($_GET["editar"])) {
    $idBuscar = (int) $_GET["editar"];
    if ($idBuscar > 0) {
        try {
            $sqlBuscar = "SELECT id_producto, nombre, descripcion, precio, cantidad, imagen FROM productos WHERE id_producto = ?";
            $stmt = $conexion->prepare($sqlBuscar);
            $stmt->bind_param("i", $idBuscar);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($filaEditar = $resultado->fetch_assoc()) {
                $idEditar = (int) $filaEditar["id_producto"];
                $nombreEditar = $filaEditar["nombre"];
                $descripcionEditar = $filaEditar["descripcion"];
                $precioEditar = $filaEditar["precio"];
                $cantidadEditar = $filaEditar["cantidad"];
                $imagenEditar = $filaEditar["imagen"];
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $mensaje = "No se pudieron cargar los datos del producto.";
        }
    }
}

// 3. Consultar todos los productos
$productos = [];
try {
    $sqlConsulta = "SELECT id_producto, nombre, descripcion, precio, cantidad, imagen, fecha_registro FROM productos ORDER BY id_producto DESC";
    $resultado = $conexion->query($sqlConsulta);
    if ($resultado) {
        $productos = $resultado->fetch_all(MYSQLI_ASSOC);
    }
} catch (mysqli_sql_exception $e) {
    $mensaje = "Error al cargar el catálogo de productos.";
}
?>

<h2><?= $idEditar > 0 ? "Modificar producto" : "Registro de productos" ?></h2>

<form method="POST" action="crudProducto.php" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="guardar">
    <input type="hidden" name="id_producto" value="<?= $idEditar ?>">
    <input type="hidden" name="imagen_actual" value="<?= imprime($imagenEditar) ?>">

    <label>Nombre del producto:</label>
    <input type="text" name="nombre" value="<?= imprime($nombreEditar) ?>" required>
    <br><br>

    <label>Descripción:</label>
    <textarea name="descripcion" rows="3"><?= imprime($descripcionEditar) ?></textarea>
    <br><br>

    <label>Precio ($):</label>
    <input type="number" name="precio" step="0.01" min="0.01" value="<?= imprime($precioEditar) ?>" required>
    <br><br>

    <label>Cantidad en existencia:</label>
    <input type="number" name="cantidad" min="0" value="<?= imprime($cantidadEditar) ?>" required>
    <br><br>

    <label>Imagen <?= $idEditar > 0 ? "(opcional si deseas cambiar: " . imprime($imagenEditar) . ")" : "" ?>:</label>
    <input type="file" name="archivo_imagen" accept="image/*" <?= $idEditar === 0 ? "required" : "" ?>>
    <br><br>

    <button type="submit"><?= $idEditar > 0 ? "Actualizar" : "Registrar" ?></button>
    <?php if ($idEditar > 0): ?>
        <a href="crudProducto.php">Cancelar</a>
    <?php endif; ?>
</form>

<p><?= imprime($mensaje) ?></p>
<hr>

<h2>Productos registrados</h2>
<?php if (count($productos) > 0): ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Fecha de registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $fila): ?>
                <tr>
                    <td><?= imprime($fila["id_producto"]) ?></td>
                    <td>
                        <img src="img/<?= imprime($fila["imagen"]) ?>"
                            alt="<?= imprime($fila["nombre"]) ?>"
                            width="65" height="50"
                            style="object-fit: cover; border-radius: 6px;">
                    </td>
                    <td><?= imprime($fila["nombre"]) ?></td>
                    <td><?= imprime($fila["descripcion"]) ?></td>
                    <td>$<?= number_format((float) $fila["precio"], 2) ?></td>
                    <td><?= imprime($fila["cantidad"]) ?></td>
                    <td><?= imprime($fila["fecha_registro"]) ?></td>
                    <td>
                        <a href="crudProducto.php?editar=<?= (int) $fila["id_producto"] ?>" style="text-decoration: none;">
                            <button type="button">Editar</button>
                        </a>

                        <form class="sinEstilo" method="POST" action="crudProducto.php" style="display:inline;"
                            onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id_producto" value="<?= (int) $fila["id_producto"] ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aún no hay productos registrados.</p>
<?php endif; ?>

<?php require_once "pie.php"; ?>