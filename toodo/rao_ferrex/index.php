<?php
require_once 'config/db.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

include 'partials/header.php'; 
?>

<!-- Contenedor principal para aplicar sticky footer -->
<div class="flex flex-col min-h-screen">

    <!-- Navbar -->
    <?php include 'partials/navbar.php'; ?>

    <!-- Contenido principal -->
    <main class="flex-grow">
        <?php
            switch ($page) {
                case 'productos':
                    include 'views/productos.php';
                    break;
                case 'search':
                    include 'views/search.php';
                    break;
                case 'contacto':
                    include 'views/contacto.php';
                    break;
                default:
                    include 'views/home.php';
                    break;
            }
        ?>
    </main>

    <!-- Footer -->
    <?php include 'partials/footer.php'; ?>

</div>
