<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rzen Pancing - Toko Alat Pancing Terlengkap')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    @vite(['resources/css/app.css', 'resources/css/style.css', 'resources/css/animation.css'])

    @stack('styles')
</head>
<body>
    @include('layout.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('layout.partials.footer')

    <!-- Scripts -->
    @vite(['resources/js/main.js', 'resources/js/animation.js'])

    @stack('scripts')
</body>
</html>