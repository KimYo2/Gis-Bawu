<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kantor Desa & Pelayanan',
                'slug' => 'kantor-desa',
                'icon' => 'fa-landmark',
                'color' => '#3B82F6', // Blue
            ],
            [
                'name' => 'Sekolah & Pendidikan',
                'slug' => 'pendidikan',
                'icon' => 'fa-school',
                'color' => '#10B981', // Green
            ],
            [
                'name' => 'Tempat Ibadah',
                'slug' => 'ibadah',
                'icon' => 'fa-mosque',
                'color' => '#059669', // Dark Green
            ],
            [
                'name' => 'Pasar & UMKM',
                'slug' => 'umkm',
                'icon' => 'fa-store',
                'color' => '#F59E0B', // Amber
            ],
            [
                'name' => 'Fasilitas Kesehatan',
                'slug' => 'kesehatan',
                'icon' => 'fa-hospital',
                'color' => '#EF4444', // Red
            ],
            [
                'name' => 'Wisata & Hiburan',
                'slug' => 'wisata',
                'icon' => 'fa-tree',
                'color' => '#8B5CF6', // Purple
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
