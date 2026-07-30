<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Agus Setiawan, M.Kom. — Dosen Manajemen Informatika POLSRI')</title>
    <meta name="description" content="@yield('meta_description', 'Portofolio Akademik & Tridharma Perguruan Tinggi Agus Setiawan, M.Kom. - Dosen Tetap Manajemen Informatika Politeknik Negeri Sriwijaya.')">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,600..900;1,600..900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Compiled Tailwind CSS (local) -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- Alpine.js (local) -->
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    
    @stack('styles')
</head>
<body class="bg-slate-950 text-slate-100 antialiased selection:bg-amber-500 selection:text-slate-950 min-h-screen">
    @yield('content')
    
    @stack('scripts')
</body>
</html>
