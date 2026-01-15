<?php
include 'conexion.php';
if (isset($_GET['op'])) {
    $op = $_GET['op'];
    if ($op == "editar") {
        $id = $_GET['id'];
        $sql = "SELECT * FROM rol_reparto WHERE id_rol_reparto=" . $id;
        $resultado = mysqli_query($conexionBD, $sql);
        $fila = $resultado->fetch_assoc();

        $codigo = $fila['id_rol_reparto'];
        $descri = $fila['descripcion'];
     
    } else {
        $codigo = '0';
        $descri = '';
       
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Artículo</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Actualizar rol</h2>

        <form action="producto_abm.php" method="get" class="p-4 border rounded bg-light">
            <div class="form-group">
                <label for="txtCodigo">Código</label>
                <input type="text" name="txtCodigo" class="form-control" value="<?php echo isset($codigo) ? $codigo : '0'; ?>" readonly>
            </div>
            
            <div class="form-group">
                <label for="txtDescripcion">Descripción</label>
                <input type="text" name="txtDescripcion" class="form-control" value="<?php echo isset($descri) ? $descri : ''; ?>">
            </div>
            
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="producto_lista.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    <!-- Optional JavaScript for Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>