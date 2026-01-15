<?php
include_once 'conexion.php';
include_once 'producto-abm.php';

// Inicialización de la búsqueda
$busqueda = $_GET['busqueda'] ?? '';

// Consulta para obtener los productos
$resultado = mysqli_query($conexionDB, "SELECT * FROM productos WHERE descripcion LIKE '%$busqueda%'");

// Verificar si no hay productos
if (mysqli_num_rows($resultado) == 0) {
    echo "<p>No hay productos disponibles.</p>";
}

// Procesar la eliminación de un producto si se recibe el código
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo'])) {
    $codigo = mysqli_real_escape_string($conexionDB, $_POST['codigo']);
    
    // Llamar a la función de eliminación directamente
    if (eliminarProducto($codigo)) {
        // Redirigir a la misma página para actualizar la lista
        header('Location: producto-lista.php');
        exit;
    } else {
        echo "Error al eliminar el producto.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <section>
        <h1>Lista de Productos</h1>

        <!-- Formulario de búsqueda -->
        <form method="get">
            <input type="text" name="busqueda" placeholder="Buscar producto" value="<?= $busqueda ?>">
            <button type="submit">Buscar</button>
        </form>

        <!-- Enlace para agregar un nuevo producto -->
        <a href="producto-from.php">Agregar Nuevo Producto</a>

        <!-- Tabla de productos -->
        <table>
            <thead>
                <tr><th>Código</th><th>Descripción</th><th>Stock</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php while ($producto = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?= $producto['codigo'] ?></td>
                        <td><?= $producto['descripcion'] ?></td>
                        <td><?= $producto['stock'] ?></td>
                        <td>
                            <!-- Enlace para editar el producto -->
                            <a href="producto-from.php?codigo=<?= $producto['codigo'] ?>">Editar</a>
                            
                            <!-- Formulario para eliminar el producto -->
                            <form action="producto-lista.php" method="post" style="display:inline;">
                                <input type="hidden" name="codigo" value="<?= $producto['codigo'] ?>">
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>
</body>
</html>