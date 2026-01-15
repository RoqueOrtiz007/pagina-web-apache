<div class="container mx-auto p-4">
    <!-- Hero Section (Carrusel de banners) -->
    <div class="swiper my-8">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="assets/img/carrosel1.jpg" alt="Banner 1" class="w-full h-64 object-cover rounded-lg shadow-lg">
            </div>
            <div class="swiper-slide">
                <img src="assets/img/carrosel2.jpg" alt="Banner 2" class="w-full h-64 object-cover rounded-lg shadow-lg">
            </div>
            <div class="swiper-slide">
                <img src="assets/img/carrosel3.jpg" alt="Banner 3" class="w-full h-64 object-cover rounded-lg shadow-lg">
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- Título de la sección -->
    <h1 class="text-3xl font-bold text-center mb-6">Bienvenido a Ferretería Online</h1>

    <!-- Sección de productos destacados -->
    <section class="products mb-10">
        <h2 class="text-2xl font-semibold mb-4">Últimos productos</h2>
        <div class="swiper my-8">
            <div class="swiper-wrapper">
                <!-- Aquí generamos dinámicamente los productos -->
                <?php
                // Aquí debes incluir tu lógica para obtener los productos desde la base de datos
                $productos = [
                    ["img" => "productos/image1.png", "name" => "Producto 1", "price" => "Gs. 50.000", "availability" => "En stock"],
                    ["img" => "productos/image2.png", "name" => "Producto 2", "price" => "Gs. 40.000", "availability" => "En stock"],
                    ["img" => "productos/image3.png", "name" => "Producto 3", "price" => "Gs. 30.000", "availability" => "Agotado"],
                    ["img" => "productos/image4.png", "name" => "Producto 4", "price" => "Gs. 60.000", "availability" => "En stock"],
                ];
                foreach ($productos as $producto) {
                    echo "
                    <div class='swiper-slide'>
                        <article class='product bg-white rounded-lg shadow-lg p-4'>
                            <img src='{$producto['img']}' alt='{$producto['name']}' class='w-full h-40 object-cover rounded-md mb-4'>
                            <h3 class='text-lg font-semibold mb-2'>{$producto['name']}</h3>
                            <p class='text-xl text-green-500 mb-2'>{$producto['price']}</p>
                            <p class='text-sm text-gray-500'>{$producto['availability']}</p>
                        </article>
                    </div>
                    ";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Carrusel de imágenes adicionales -->
    <section class="carousel mb-10">
        <h2 class="text-2xl font-semibold mb-4">Ofertas Especiales</h2>
        <div class="swiper my-8">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="assets/img/carrosel1.jpg" alt="Imagen 1" class="w-full h-64 object-cover rounded-lg shadow-md">
                </div>
                <div class="swiper-slide">
                    <img src="assets/img/carrosel2.jpg" alt="Imagen 2" class="w-full h-64 object-cover rounded-lg shadow-md">
                </div>
                <div class="swiper-slide">
                    <img src="assets/img/carrosel3.jpg" alt="Imagen 3" class="w-full h-64 object-cover rounded-lg shadow-md">
                </div>
                <div class="swiper-slide">
                    <img src="assets/img/carrosel4.jpg" alt="Imagen 4" class="w-full h-64 object-cover rounded-lg shadow-md">
                </div>
            </div>
        </div>
    </section>

    <!-- Más productos -->
    <section class="products">
        <h2 class="text-2xl font-semibold mb-4">Más productos</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php
            // Aquí más productos de ejemplo
            foreach ($productos as $producto) {
                echo "
                <article class='product bg-white rounded-lg shadow-lg p-4'>
                    <img src='{$producto['img']}' alt='{$producto['name']}' class='w-full h-40 object-cover rounded-md mb-4'>
                    <h3 class='text-lg font-semibold mb-2'>{$producto['name']}</h3>
                    <p class='text-xl text-green-500 mb-2'>{$producto['price']}</p>
                    <p class='text-sm text-gray-500'>{$producto['availability']}</p>
                </article>
                ";
            }
            ?>
        </div>
    </section>
</div>