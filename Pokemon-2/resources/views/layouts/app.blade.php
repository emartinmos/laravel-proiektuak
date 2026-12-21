<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokedex - @yield('title', 'Gestión')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f9fb;
        }
        .pokemon-red { background-color: #CC0000; color: white; }
        .pokemon-yellow { background-color: #FFDE00; color: #2d3748; }
        .pokemon-border { border-color: #CC0000; }
        .btn-poke-primary {
            background-color: #CC0000;
            color: white;
            border: 3px solid #FFDE00;
            font-weight: bold;
            transition: all 0.2s;
        }
        .btn-poke-primary:hover {
            background-color: #990000;
            border-color: #FFC000;
        }
        .flash-success {
            background-color: #4CAF50;
            color: white;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border-left: 5px solid #008000;
        }
        .flash-error {
            background-color: #F44336;
            color: white;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            border-left: 5px solid #CC0000;
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen bg-gray-100">
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
