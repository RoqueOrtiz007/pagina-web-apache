<nav class="bg-indigo-900 p-4 shadow-md">
    <div class="container mx-auto flex justify-between items-center">
        <!-- Navbar Izquierda -->
        <div class="navbar-left flex items-center space-x-4">
            <!-- Logo -->
            <div class="logo">
                <a href="index.php?page=home">
                    <img src="assets/img/logo_rao.png" alt="Logo Ferretería" class="h-12">
                </a>
            </div>
            <!-- Título -->
            <h1 class="text-white text-2xl font-semibold tracking-wide">
                Rao Ferretería
            </h1>
        </div>

        <!-- Navbar Derecha -->
        <div class="navbar-right flex items-center space-x-6">
            <!-- Barra de Búsqueda -->
            <form action="index.php?page=search" method="GET" class="flex items-center">
                <input type="hidden" name="page" value="search">
                <input type="text" name="query" placeholder="Buscar productos..." class="p-2 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-300" required>
                <button type="submit" class="p-2 text-white">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
            <!-- Pestañas adicionales -->
            <a href="index.php?page=home" class="text-white hover:underline">Home</a>
            <a href="index.php?page=productos" class="text-white hover:underline">Productos</a>
            <a href="index.php?page=contacto" class="text-white hover:underline">Contacto</a>
        </div>
    </div>
</nav>