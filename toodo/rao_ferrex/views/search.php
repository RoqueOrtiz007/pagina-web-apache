<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Resultados de Búsqueda</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php
        $query = isset($_GET['query']) ? $_GET['query'] : '';
        $stmt = $pdo->prepare("SELECT * FROM Productos WHERE nombre_producto LIKE ?");
        $stmt->execute(['%' . $query . '%']);
        
        if ($stmt->rowCount() > 0) {
            while ($producto = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '
                <div class="bg-white rounded-lg shadow p-4">
                    <img src="' . $producto['img_url'] . '" alt="' . $producto['nombre_producto'] . '" class="w-full h-48 object-cover rounded">
                    <h2 class="text-lg font-bold mt-2">' . $producto['nombre_producto'] . '</h2>
                    <p class="text-gray-700">' . $producto['descripcion'] . '</p>
                    <p class="text-blue-500 font-bold">₲' . number_format($producto['precio'], 0, ',', '.') . '</p>
                </div>';
            }
        } else {
            echo '<p>No se encontraron resultados para "' . htmlspecialchars($query) . '".</p>';
        }
        ?>
    </div>
</div>
