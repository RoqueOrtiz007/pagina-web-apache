<?php
// Incluir conexión a la base de datos
include 'conexion.php';

// Función para agregar un producto
function agregarProducto($descripcion, $stock) {
    global $conexionDB;
    // Validar que los valores sean correctos (opcional, puedes agregar validación)
    if (empty($descripcion) || !is_numeric($stock) || $stock < 0) {
        return false; // Si la validación falla, no se agrega el producto
    }
    // Ya no es necesario generar el código, lo maneja la base de datos automáticamente
    $sql = "INSERT INTO productos (descripcion, stock) VALUES ('$descripcion', $stock)";
    
    if (mysqli_query($conexionDB, $sql)) {
        return true;
    } else {
        echo "Error: " . mysqli_error($conexionDB); // Para mostrar el error en caso de fallo
        return false;
    }
}

// Función para modificar un producto
function modificarProducto($codigo, $descripcion, $stock) {
    global $conexionDB;
    // Validar que los valores sean correctos
    if (empty($codigo) || empty($descripcion) || !is_numeric($stock) || $stock < 0) {
        return false; // Si la validación falla, no se modifica el producto
    }
    $sql = "UPDATE productos SET descripcion = '$descripcion', stock = $stock WHERE codigo = '$codigo'";

    if (mysqli_query($conexionDB, $sql)) {
        return true;
    } else {
        echo "Error: " . mysqli_error($conexionDB); // Para mostrar el error en caso de fallo
        return false;
    }
}

// Función para eliminar un producto
function eliminarProducto($codigoEliminar) {
    global $conexionDB;
    // Validar que el código esté presente
    if (empty($codigoEliminar)) {
        return false; // Si el código está vacío, no se elimina el producto
    }
    $sqlEliminar = "DELETE FROM productos WHERE codigo = '$codigoEliminar'";

    if (mysqli_query($conexionDB, $sqlEliminar)) {
        return true;
    } else {
        echo "Error: " . mysqli_error($conexionDB); // Para mostrar el error en caso de fallo
        return false;
    }
}
?>