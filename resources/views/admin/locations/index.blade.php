@extends('layouts.admin')

@section('title', 'Data Lokasi')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Manajemen Lokasi</h2>
        <a href="{{ route('admin.locations.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tambah Lokasi
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-4 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row gap-4 justify-between items-center">
            <form action="{{ route('admin.locations.index') }}" method="GET" class="relative w-full sm:w-96">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari lokasi..."
                    class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <i class="fa-solid fa-search"></i>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-3">Nama Lokasi</th>
                        <th scope="col" class="px-6 py-3">Kategori</th>
                        <th scope="col" class="px-6 py-3">Koordinat</th>
                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locations as $location)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    @if($location->image)
                                        <img src="{{ asset('storage/' . $location->image) }}" class="w-10 h-10 rounded object-cover"
                                            alt="">
                                    @else
                                        <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center text-gray-400">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    @endif
                                    <div class="flex flex-col">
                                        <span>{{ $location->name }}</span>
                                        <span class="text-xs text-gray-400">{{ Str::limit($location->address, 30) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <i class="fa-solid {{ $location->category->icon }} text-xs"
                                        style="color: {{ $location->category->color }}"></i>
                                    {{ $location->category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                {{ $location->latitude }}, {{ $location->longitude }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.locations.edit', $location) }}"
                                        class="text-blue-600 hover:text-blue-900 p-1">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.locations.destroy', $location) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus lokasi ini?');"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 p-1">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data lokasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($locations->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $locations->links() }}
            </div>
        @endif
    </div>
@endsection