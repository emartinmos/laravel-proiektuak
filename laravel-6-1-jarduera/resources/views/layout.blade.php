
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestor de Productos')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <!-- Aquí podrías incluir una barra de navegación -->
    <nav class="bg-white shadow-md p-4 mb-6">
        <div class="container mx-auto">
            <a href="{{ route('products.index') }}" class="text-lg font-bold">Gestor de Productos</a>
        </div>
    </nav>

    <main class="container mx-auto px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">¡Éxito!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center mt-10 text-gray-500 py-4">
        <p>© {{ date('Y') }} Mi Aplicación.</p>
    </footer>
</body>
</html>
