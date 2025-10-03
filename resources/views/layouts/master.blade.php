<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestionnaire de Véhicules') || Gestionnaire de Véhicules</title>

    <!-- Tailwind CSS -->
    @vite('resources/css/app.css')

    <!-- Optionnel: Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    @yield('content')
</body>
</html>
