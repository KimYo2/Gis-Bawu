<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - SIG Desa Bawu</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Using the same styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet CSS for Admin Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-slate-100 text-slate-800 antialiased font-sans">

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 border-r border-slate-800 hidden md:flex flex-col fixed h-full z-10 shadow-xl">
            <div class="h-16 flex items-center px-6 border-b border-white/10 bg-white/5">
                <div class="flex items-center gap-3 text-white">
                    <div
                        class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                        <i class="fa-solid fa-map-location-dot text-sm"></i>
                    </div>
                    <span class="text-lg font-bold tracking-tight">SIG Admin</span>
                </div>
            </div>

            <nav class="flex-grow p-4 space-y-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 border border-transparent {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5"></i>
                    Dashboard
                </a>

                <div class="pt-6 pb-2">
                    <p class="px-4 text-[0.65rem] font-bold text-slate-500 uppercase tracking-widest">Manajemen Data</p>
                </div>

                <a href="{{ route('admin.locations.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 border border-transparent {{ request()->routeIs('admin.locations.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-map-pin w-5"></i>
                    Data Lokasi
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 border border-transparent {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-tags w-5"></i>
                    Kategori
                </a>

                <div class="pt-6 pb-2">
                    <p class="px-4 text-[0.65rem] font-bold text-slate-500 uppercase tracking-widest">System</p>
                </div>

                <a href="{{ route('map.index') }}" target="_blank"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-400 hover:bg-white/5 hover:text-white border border-transparent transition-all duration-200">
                    <i class="fa-solid fa-external-link-alt w-5"></i>
                    Lihat Website
                </a>
            </nav>

            <div class="p-4 border-t border-white/10 bg-white/5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-3 w-full px-4 py-2.5 text-sm font-medium text-red-400 rounded-xl hover:bg-red-500/10 hover:text-red-300 transition-all duration-200 group">
                        <i
                            class="fa-solid fa-right-from-bracket w-5 group-hover:translate-x-1 transition-transform"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 md:ml-64 flex flex-col min-h-screen">
            <!-- Mobile Header -->
            <header
                class="md:hidden h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 sticky top-0 z-20">
                <span class="font-bold text-lg text-gray-800">SIG Admin</span>
                <button class="text-gray-600 focus:outline-none">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </header>

            <div class="p-6">
                <!-- Page Header -->
                @if (isset($header))
                    <div class="mb-8 flex items-center justify-between">
                        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $header }}</h1>
                        <div
                            class="text-sm text-slate-500 font-medium bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
                            {{ date('d F Y') }}
                        </div>
                    </div>
                @endif

                <!-- Flash Messages -->
                @if (session('success'))
                    <div
                        class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                        <i class="fa-solid fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @stack('scripts')
</body>

</html>