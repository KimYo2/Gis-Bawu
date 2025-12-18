@extends('layouts.app')

@section('title', 'Peta Desa Bawu')

@push('styles')
    <style>
        /* Mobile-first adjustments for sidebar */
        @media (max-width: 640px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                position: absolute;
                height: calc(100vh - 4rem);
                /* Full height minus navbar */
                z-index: 20;
            }

            #sidebar.open {
                transform: translateX(0);
            }

            #map-container {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="flex flex-grow h-[calc(100vh-4rem)] relative overflow-hidden">

        <!-- Sidebar Toggle Button (Mobile Only) -->
        <button id="sidebar-toggle"
            class="sm:hidden absolute top-4 left-4 z-30 bg-white p-2 rounded shadow-md text-gray-700">
            <i class="fa-solid fa-bars"></i>
        </button>

        <!-- Sidebar Filter -->
        <aside id="sidebar"
            class="w-80 bg-white/95 backdrop-blur-sm border-r border-slate-200 flex flex-col shadow-2xl sm:translate-x-0 sm:static absolute h-full z-20">
            <div class="p-5 border-b border-slate-200 bg-slate-50/50">
                <h2 class="text-lg font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-filter text-blue-600"></i>
                    Filter Lokasi
                </h2>
                <div class="relative">
                    <input type="text" id="search-input" placeholder="Cari lokasi disini..."
                        class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-xl text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all duration-200 bg-white text-slate-800 placeholder-slate-400">
                    <div class="absolute left-3.5 top-3 text-slate-400">
                        <i class="fa-solid fa-search"></i>
                    </div>
                </div>
            </div>

            <div class="flex-grow overflow-y-auto p-4 space-y-2">
                <button
                    class="filter-btn w-full text-left px-4 py-3.5 rounded-xl flex items-center gap-3 transition-all duration-200 bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 text-blue-800 border border-blue-200 shadow-sm hover:shadow-md mb-3 group"
                    data-category="all">
                    <div
                        class="w-10 h-10 rounded-lg bg-white shadow-sm ring-1 ring-blue-100 flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform duration-200">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <span class="font-bold text-sm tracking-wide">Semua Kategori</span>
                </button>

                @foreach($categories as $category)
                    <button
                        class="filter-btn w-full text-left px-4 py-3 rounded-xl flex items-center gap-4 transition-all duration-200 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 shadow-sm hover:shadow-md hover:border-slate-300 mb-2.5 group"
                        data-category="{{ $category->slug }}">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform duration-200"
                            style="background-color: {{ $category->color }}15; color: {{ $category->color }}; ring: 1px solid {{ $category->color }}30;">
                            <i class="fa-solid {{ $category->icon }}"></i>
                        </div>
                        <span class="font-semibold text-sm">{{ $category->name }}</span>
                    </button>
                @endforeach
            </div>

            <div class="p-4 border-t border-slate-200 bg-slate-50">
                <p class="text-[0.65rem] text-center text-slate-400 font-medium uppercase tracking-widest">
                    &copy; {{ date('Y') }} Pemerintah Desa Bawu
                </p>
            </div>
        </aside>

        <!-- Map Container -->
        <div id="map-container" class="flex-grow relative z-0 h-full w-full">
            <div id="map" class="h-full w-full"></div>

            <!-- Loading Indicator -->
            <div id="loading-indicator"
                class="absolute top-4 right-4 bg-white/90 backdrop-blur px-4 py-2 rounded-lg shadow-md z-[400] hidden">
                <div class="flex items-center gap-2 text-sm font-medium text-gray-600">
                    <i class="fa-solid fa-spinner fa-spin text-blue-600"></i>
                    <span>Memuat data...</span>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- 1. Initialize Map ---
            // Center on Bawu (Centroid of expanded polygon)
            const mapCenter = [-6.632, 110.720];
            const map = L.map('map', { zoomControl: false }).setView(mapCenter, 13); // Zoomed out slightly to fit village

            // Add Zoom Control to bottom right
            L.control.zoom({
                position: 'bottomright'
            }).addTo(map);

            // Add Tile Layer (OpenStreetMap)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // --- 1.5 Render Village Boundary ---
            @if(isset($village) && $village->coordinates)
                const villageCoords = @json($village->coordinates);
                const villageColor = "{{ $village->color ?? '#FF0000' }}";

                L.polygon(villageCoords, {
                    color: '#007BFF', // Blue border
                    weight: 3,
                    fillColor: villageColor, // Red fill (from database)
                    fillOpacity: 0.35 // Slightly more visible fill
                }).addTo(map).bindPopup("<b>{{ $village->name }}</b><br>{{ $village->description }}");
            @endif

            // --- 2. Marker System ---
            let markersLayer = L.layerGroup().addTo(map);
            let allLocations = []; // Store fetched data

            // Function to create custom icon
            function createIcon(iconClass, color) {
                return L.divIcon({
                    className: 'custom-div-icon',
                    html: `<div style="background-color: ${color}; width: 32px; height: 32px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; color: white;">
                                                        <i class="fa-solid ${iconClass}" style="font-size: 14px;"></i>
                                                       </div>`,
                    iconSize: [32, 32],
                    iconAnchor: [16, 32], // Bottom center (roughly) - actually center for circle
                    popupAnchor: [0, -36]
                });
            }

            // Function to fetch data
            function fetchLocations(category = 'all', search = '') {
                const loading = document.getElementById('loading-indicator');
                loading.classList.remove('hidden');

                const url = new URL('{{ route('api.locations') }}');
                if (category !== 'all') url.searchParams.append('category', category);
                if (search) url.searchParams.append('search', search);

                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        allLocations = data;
                        renderMarkers(data);
                    })
                    .catch(error => console.error('Error fetching data:', error))
                    .finally(() => {
                        loading.classList.add('hidden');
                    });
            }

            // Function to render markers
            function renderMarkers(locations) {
                markersLayer.clearLayers();

                const bounds = L.latLngBounds();

                locations.forEach(loc => {
                    if (loc.latitude && loc.longitude) {
                        const icon = createIcon(loc.category.icon, loc.category.color);

                        const marker = L.marker([loc.latitude, loc.longitude], { icon: icon })
                            .bindPopup(`
                                                            <div class="p-1 min-w-[200px]">
                                                                <span class="text-xs font-bold uppercase tracking-wider px-2 py-0.5 rounded-full text-white mb-2 inline-block" style="background-color: ${loc.category.color}">
                                                                    ${loc.category.name}
                                                                </span>
                                                                <h3 class="text-lg font-bold text-gray-900 leading-tight mb-1">${loc.name}</h3>
                                                                ${loc.image ? `<img src="/storage/${loc.image}" class="w-full h-32 object-cover rounded-md mb-2 mt-1">` : ''}
                                                                <p class="text-sm text-gray-600 mb-2">${loc.description || 'Tidak ada deskripsi'}</p>
                                                                <div class="text-xs text-gray-500 flex items-start gap-1">
                                                                    <i class="fa-solid fa-location-dot mt-0.5"></i>
                                                                    <span>${loc.address || 'Alamat tidak tersedia'}</span>
                                                                </div>
                                                            </div>
                                                        `);

                        markersLayer.addLayer(marker);
                        bounds.extend([loc.latitude, loc.longitude]);
                    }
                });

                // Fit bounds if we have markers, otherwise stay at default
                if (locations.length > 0) {
                    map.fitBounds(bounds, { padding: [50, 50], maxZoom: 18 });
                }
            }

            // --- 3. Event Listeners ---

            // Initial Fetch
            fetchLocations();

            // Category Filter Buttons
            const filterBtns = document.querySelectorAll('.filter-btn');
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Update active state UI
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-blue-50', 'text-blue-700', 'border-blue-200', 'font-medium');
                        b.classList.add('text-gray-600', 'border-transparent');
                        b.querySelector('div').classList.remove('bg-blue-100', 'text-blue-600');
                        // We need to restore original colors for icons if not active, 
                        // but for simplicity let's just re-apply base classes
                    });

                    btn.classList.add('bg-blue-50', 'text-blue-700', 'border-blue-200', 'font-medium');
                    btn.classList.remove('text-gray-600', 'border-transparent');

                    // Trigger fetch
                    const category = btn.dataset.category;
                    const search = document.getElementById('search-input').value; // Keep search term
                    fetchLocations(category, search);

                    // Close mobile sidebar
                    if (window.innerWidth < 640) {
                        document.getElementById('sidebar').classList.remove('open');
                    }
                });
            });

            // Search Input
            let debounceTimer;
            document.getElementById('search-input').addEventListener('input', (e) => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    const search = e.target.value;
                    // Get currently active category
                    const activeBtn = document.querySelector('.filter-btn.bg-blue-50');
                    const category = activeBtn ? activeBtn.dataset.category : 'all';

                    fetchLocations(category, search);
                }, 500);
            });

            // Mobile Sidebar Toggle
            const sidebar = document.getElementById('sidebar');
            document.getElementById('sidebar-toggle').addEventListener('click', () => {
                sidebar.classList.toggle('open');
            });

            // Close sidebar when clicking map on mobile
            map.on('click', () => {
                if (window.innerWidth < 640 && sidebar.classList.contains('open')) {
                    sidebar.classList.remove('open');
                }
            });
        });
    </script>
@endpush