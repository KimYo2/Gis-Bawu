@extends('layouts.admin')

@section('title', 'Edit Lokasi')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.locations.index') }}"
            class="text-gray-500 hover:text-gray-700 text-sm flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Data Lokasi
        </a>
        <h2 class="text-xl font-bold text-gray-800 mt-2">Edit Lokasi: {{ $location->name }}</h2>
    </div>

    <form action="{{ route('admin.locations.update', $location) }}" method="POST" enctype="multipart/form-data"
        class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
            <!-- Form Inputs -->
            <div class="p-6 space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $location->name) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" id="category_id" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $location->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $location->latitude) }}"
                            required readonly
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none cursor-not-allowed">
                        @error('latitude')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                        <input type="text" name="longitude" id="longitude"
                            value="{{ old('longitude', $location->longitude) }}" required readonly
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none cursor-not-allowed">
                        @error('longitude')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" id="address" rows="2"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $location->address) }}</textarea>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $location->description) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Update Foto (Opsional)</label>
                    @if($location->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $location->image) }}" class="h-20 w-auto rounded border"
                                alt="Current Image">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @error('image')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                </div>
            </div>

            <!-- Map Picker -->
            <div class="h-96 lg:h-auto bg-gray-100 relative min-h-[400px]">
                <div id="map" class="absolute inset-0 z-0"></div>
                <div class="absolute top-4 right-4 z-[400] bg-white p-2 rounded shadow text-xs">
                    Geser marker untuk ubah lokasi
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
            <a href="{{ route('admin.locations.index') }}"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initial Coords from Model
            const initialLat = {{ $location->latitude }};
            const initialLng = {{ $location->longitude }};

            const map = L.map('map').setView([initialLat, initialLng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Draggable Marker
            const marker = L.marker([initialLat, initialLng], {
                draggable: true
            }).addTo(map);

            // Update Inputs when marker is moved
            function updateCoordinates(lat, lng) {
                document.getElementById('latitude').value = lat.toFixed(8);
                document.getElementById('longitude').value = lng.toFixed(8);
            }

            marker.on('dragend', function (e) {
                const latlng = marker.getLatLng();
                updateCoordinates(latlng.lat, latlng.lng);
            });

            // Click map to move marker
            map.on('click', function (e) {
                marker.setLatLng(e.latlng);
                updateCoordinates(e.latlng.lat, e.latlng.lng);
            });
        });
    </script>
@endpush