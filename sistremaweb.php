<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Productos para Hombres</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Estilo personalizado para la fuente Inter */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white min-h-screen">
    <header class="bg-gray-900 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-blue-400">
                Hombre Estilo
            </h1>
            <nav>
                <ul class="flex space-x-6">
                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition duration-300">Inicio</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition duration-300">Productos</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition duration-300">Contacto</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-blue-400 transition duration-300">Carrito</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container mx-auto p-4 mt-8">
        <div class="bg-gray-800 p-8 rounded-xl shadow-2xl text-center mb-12">
            <h2 class="text-5xl font-extrabold text-blue-400 mb-4">
                Descubre lo Mejor para el Hombre Moderno
            </h2>
            <p class="text-gray-300 text-xl mb-6 max-w-2xl mx-auto">
                Explora nuestra exclusiva colección de productos diseñados para realzar tu estilo y comodidad.
            </p>
        </div>

        <section class="mb-12">
            <h3 class="text-4xl font-bold text-center text-blue-400 mb-8">Nuestros Productos</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:scale-105">
                    <img src="https://placehold.co/400x300/1E3A8A/FFFFFF?text=Reloj+Elegante" alt="Reloj Elegante" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-2xl font-semibold text-white mb-2">Reloj Clásico</h4>
                        <p class="text-gray-400 text-lg mb-4">Un accesorio imprescindible para cualquier ocasión.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-400 font-bold text-2xl">$120.00</span>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">
                                Añadir al Carrito
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:scale-105">
                    <img src="https://placehold.co/400x300/1E3A8A/FFFFFF?text=Cartera+Cuero" alt="Cartera de Cuero" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-2xl font-semibold text-white mb-2">Cartera de Cuero</h4>
                        <p class="text-gray-400 text-lg mb-4">Durabilidad y estilo en un solo lugar.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-400 font-bold text-2xl">$45.00</span>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">
                                Añadir al Carrito
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:scale-105">
                    <img src="https://placehold.co/400x300/1E3A8A/FFFFFF?text=Perfume+Exclusivo" alt="Perfume Exclusivo" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-2xl font-semibold text-white mb-2">Perfume Exclusivo</h4>
                        <p class="text-gray-400 text-lg mb-4">Una fragancia que define tu presencia.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-400 font-bold text-2xl">$80.00</span>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">
                                Añadir al Carrito
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden transform transition duration-300 hover:scale-105">
                    <img src="https://placehold.co/400x300/1E3A8A/FFFFFF?text=Zapatos+Casuales" alt="Zapatos Casuales" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-2xl font-semibold text-white mb-2">Zapatos Casuales</h4>
                        <p class="text-gray-400 text-lg mb-4">Comodidad y estilo para tu día a día.</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-400 font-bold text-2xl">$95.00</span>
                            <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">
                                Añadir al Carrito
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gray-900 p-6 text-center text-gray-400 shadow-inner mt-12">
        <p>&copy; 2025 Hombre Estilo. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
