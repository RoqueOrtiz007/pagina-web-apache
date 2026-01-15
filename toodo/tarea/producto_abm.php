<?php
include 'conexion.php';

if ($_GET['op'] == 'eliminar') {
    $codigo = $_GET['id'];
    $sql = "DELETE FROM rol_reparto WHERE id_rol_reparto=" . $codigo;
} else {
    $codigo = $_GET['txtCodigo'];
    $descripcion = $_GET['txtDescripcion'];


    if ($_GET['op'] == "agregar") {
        $sql = "INSERT INTO rol_reparto(descripcion) VALUES('$descripcion')";
    } else if ($_GET['op'] == "editar") {
        $sql = "UPDATE rol_reparto SET  descripcion='$descripcion' WHERE id_rol_reparto='$codigo'";
    }
}

$datos = mysqli_query($conexionBD, $sql);
header('Location:producto_lista.php');
?>
