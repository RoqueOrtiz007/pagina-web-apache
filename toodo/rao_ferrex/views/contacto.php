<div class="container mx-auto p-4">
    <!-- Título de la sección -->
    <h1 class="text-3xl font-bold text-center mb-6">Contáctanos</h1>

    <!-- Descripción -->
    <p class="text-center mb-6 text-lg">Estamos para ayudarte. Puedes contactarnos a través de los siguientes medios o llenar el formulario de contacto.</p>

    <!-- Formulario de contacto -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Formulario -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-4">Formulario de Contacto</h2>
            <form action="#" method="POST">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" id="name" name="name" class="w-full p-3 mt-2 border border-gray-300 rounded-lg" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="w-full p-3 mt-2 border border-gray-300 rounded-lg" required>
                </div>

                <div class="mb-4">
                    <label for="message" class="block text-sm font-medium text-gray-700">Mensaje</label>
                    <textarea id="message" name="message" class="w-full p-3 mt-2 border border-gray-300 rounded-lg" rows="4" required></textarea>
                </div>

                <div class="mb-4 text-center">
                    <button type="submit" class="w-full bg-blue-500 text-white p-3 rounded-lg hover:bg-blue-600 transition duration-300">Enviar Mensaje</button>
                </div>
            </form>
        </div>

        <!-- Tarjeta con la información de contacto -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-4">Información de Contacto</h2>
            <div class="mb-4">
                <h3 class="text-lg font-semibold">Dirección</h3>
                <p>Calle Falsa 123, Ciudad X, Paraguay</p>
            </div>
            <div class="mb-4">
                <h3 class="text-lg font-semibold">Teléfono</h3>
                <p><a href="tel:+0981123456" class="text-blue-500">0981-123456</a></p>
            </div>
            <div class="mb-4">
                <h3 class="text-lg font-semibold">Correo Electrónico</h3>
                <p><a href="mailto:contacto@ferreteriaonline.com" class="text-blue-500">contacto@ferreteriaonline.com</a></p>
            </div>
            <div class="mb-4">
                <h3 class="text-lg font-semibold">Horarios de Atención</h3>
                <p>Lunes a Viernes: 08:00 - 18:00</p>
                <p>Sábados: 09:00 - 14:00</p>
                <p>Domingos: Cerrado</p>
            </div>
        </div>
    </div>

    <!-- Mapa interactivo -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-center mb-4">Visítanos</h2>
        <div class="w-full h-96">
            <!-- Mapa de Google Maps -->
            <iframe class="w-full h-full border-none" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3004.8974893983277!2d-75.16522178477913!3d39.95258357942454!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c6c77fd44a6a7f%3A0x3b09b6256d7c3d89!2sPhiladelphia%2C%20PA%2C%20EE.%20UU.!5e0!3m2!1ses!2spe!4v1607674462814!5m2!1ses!2spe" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</div>