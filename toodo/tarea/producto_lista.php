<?php
include 'conexion.php';

$condicion = "";
$sql = "SELECT * FROM rol_reparto " . $condicion;
$resultado = mysqli_query($conexionBD, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>roles de reparto </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4">Listar roles de reparto</h1>

        <!-- Botón Agregar Nuevo Artículo -->
        <div class="text-right mb-3">
            <a href="producto_form.php?op=agregar&id=0" class="btn btn-primary">Agregar Nuevo ROL</a>
        </div>

        <!-- Tabla de Artículos -->
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>id_rol_reparto</th>
                    <th>descripcion</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Supón que $resultado tiene los datos de los artículos
                while ($fila = $resultado->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $fila['id_rol_reparto']; ?></td>
                    <td><?php echo $fila['descripcion']; ?></td>
                    
                    <td>
                        <a href="producto_form.php?op=editar&id=<?php echo $fila['id_rol_reparto']; ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="producto_abm.php?op=eliminar&id=<?php echo $fila['id_rol_reparto']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Scripts de Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
