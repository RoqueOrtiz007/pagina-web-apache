<?php
// Incluir conexión a la base de datos y los métodos de ABM
include 'conexion.php';
include 'producto-abm.php'; // Incluir los métodos de ABM para productos

// Inicializar las variables
$codigo = '';
$descripcion = '';
$stock = '';

// Verificar si estamos editando un producto
if (isset($_GET['codigo']) && !empty($_GET['codigo'])) {
    $codigo = mysqli_real_escape_string($conexionDB, $_GET['codigo']);
    
    // Obtener los datos del producto
    $sql = "SELECT * FROM productos WHERE codigo = '$codigo'";
    $resultado = mysqli_query($conexionDB, $sql);
    $producto = mysqli_fetch_assoc($resultado);

    if ($producto) {
        // Asignar los datos del producto a las variables
        $descripcion = $producto['descripcion'];
        $stock = $producto['stock'];
    }
}

// Verificar si el formulario es enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener y sanitizar los datos del formulario
    $descripcion = mysqli_real_escape_string($conexionDB, $_POST['txtDescripcion']);
    $stock = intval($_POST['txtStock']);

    // Verificar si estamos agregando o modificando un producto
    if (isset($_POST['txtCodigo']) && !empty($_POST['txtCodigo'])) {
        // Modificación de producto
        $codigo = mysqli_real_escape_string($conexionDB, $_POST['txtCodigo']);
        if (modificarProducto($codigo, $descripcion, $stock)) {
            // Redirigir a la lista de productos después de la modificación
            header('Location: producto-lista.php');
            exit;
        } else {
            echo "Error al modificar el producto.";
        }
    } else {
        // Agregar un nuevo producto
        if (agregarProducto($descripcion, $stock)) {
            // Redirigir a la lista de productos después de agregar
            header('Location: producto-lista.php');
            exit;
        } else {
            echo "Error al agregar el producto.";
        }
    }
}

// Verificar si el botón "Cancelar" fue presionado
if (isset($_POST['cancelar'])) {
    // Redirigir a la lista de productos
    header('Location: producto-lista.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Producto</title>
</head>
<body>
    <div class="contenedor">
        <section class="titulo">
            <h1><?php echo $codigo ? 'Editar Producto' : 'Agregar Nuevo Producto'; ?></h1>
            <form action="producto-from.php" method="post">
                <!-- Campo de código, solo se muestra en edición -->
                <p>Código
                    <input type="text" name="txtCodigo" value="<?php echo $codigo; ?>" readonly>
                </p>

                <p>Descripción
                    <input type="text" name="txtDescripcion" value="<?php echo htmlspecialchars($descripcion); ?>">
                </p>

                <p>Stock
                    <input type="number" name="txtStock" value="<?php echo $stock; ?>" min="0">
                </p>

                <!-- Botón de guardar -->
                <input type="submit" value="Guardar">

                <!-- Botón de cancelar (redirige a la lista de productos) -->
                <input type="submit" name="cancelar" value="Cancelar">
            </form>
        </section>
    </div>
</body>
</html>