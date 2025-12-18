@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <!-- Stats Card -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100 flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                <i class="fa-solid fa-map-pin text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Lokasi</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Location::count() }}</p>
            </div>
        </div>

        <!-- Stats Card -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100 flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                <i class="fa-solid fa-tags text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Kategori</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Category::count() }}</p>
            </div>
        </div>

        <!-- Stats Card -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100 flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                <i class="fa-solid fa-users text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Pengguna Admin</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\User::count() }}</p>
            </div>
        </div>

    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Selamat Datang di Panel Admin</h3>
        </div>
        <div class="p-6">
            <p class="text-gray-600">
                Halo, <strong>{{ Auth::user()->name }}</strong>.
                Gunakan sidebar di sebelah kiri untuk mengelola data lokasi dan kategori sistem informasi geografis desa.
            </p>

            <div class="mt-6 flex gap-4">
                <a href="{{ route('admin.locations.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Lokasi Baru
                </a>
                <a href="{{ route('map.index') }}" target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue active:text-gray-800 active:bg-gray-50 transition ease-in-out duration-150">
                    <i class="fa-solid fa-map mr-2"></i> Lihat Peta Publik
                </a>
            </div>
        </div>
    </div>
@endsection