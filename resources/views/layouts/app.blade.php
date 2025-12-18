<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIG Desa Bawu')</title>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 0.5rem;
        }

        #map {
            z-index: 10;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-slate-100 text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900">

    <div class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <nav
            class="bg-white/90 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50 shadow-sm transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ url('/') }}" class="flex-shrink-0 flex items-center gap-3 group">
                            <div
                                class="w-9 h-9 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center text-white font-bold shadow-md group-hover:shadow-blue-200 group-hover:scale-105 transition-all duration-200">
                                <i class="fa-solid fa-map-location-dot text-lg"></i>
                            </div>
                            <div class="flex flex-col">
                                <h1
                                    class="text-xl font-bold text-slate-900 tracking-tight leading-none group-hover:text-blue-700 transition-colors">
                                    SIG Desa Bawu</h1>
                                <p class="text-[0.65rem] uppercase tracking-wider text-slate-500 font-semibold mt-0.5">
                                    Sistem Informasi Geografis</p>
                            </div>
                        </a>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg shadow-sm hover:bg-slate-50 hover:text-blue-600 hover:border-blue-200 hover:shadow transition-all duration-200">
                            <i class="fa-solid fa-lock text-slate-400"></i>
                            Admin Login
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow flex flex-col relative">
            @yield('content')
        </main>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @stack('scripts')
</body>

</html>