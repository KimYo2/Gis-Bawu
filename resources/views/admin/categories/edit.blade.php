@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}"
            class="text-gray-500 hover:text-gray-700 text-sm flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Kategori
        </a>
        <h2 class="text-xl font-bold text-gray-800 mt-2">Edit Kategori: {{ $category->name }}</h2>
    </div>

    <div class="max-w-2xl bg-white rounded-lg shadow-sm border border-gray-200">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug (URL)</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">Class Icon (FontAwesome)</label>
                    <div class="flex gap-2">
                        <span
                            class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                            fa-solid
                        </span>
                        <input type="text" name="icon" id="icon"
                            value="{{ old('icon', str_replace('fa-solid ', '', $category->icon)) }}" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-r-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Warna Marker</label>
                    <input type="color" name="color" id="color" value="{{ old('color', $category->color) }}" required
                        class="w-full h-10 p-1 border border-gray-300 rounded-lg cursor-pointer">
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Update Kategori
                </button>
            </div>
        </form>
    </div>
@endsection