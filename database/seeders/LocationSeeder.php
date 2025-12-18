<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Category;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Real coordinates from User Data

        $kategori_pendidikan = Category::where('slug', 'pendidikan')->first()->id;
        $kategori_ibadah = Category::where('slug', 'ibadah')->first()->id;
        $kategori_kesehatan = Category::where('slug', 'kesehatan')->first()->id;

        Location::create([
            'name' => 'SDN 1 BAWU',
            'category_id' => $kategori_pendidikan,
            'description' => 'Fasilitas Pendidikan Dasar',
            'latitude' => -6.628295022,
            'longitude' => 110.7186743,
            'address' => 'Jl. Raya Bawu, Jepara'
        ]);

        Location::create([
            'name' => 'Masjid AL-Muttaqin',
            'category_id' => $kategori_ibadah,
            'description' => 'Fasilitas Keagamaan',
            'latitude' => -6.629029379,
            'longitude' => 110.7197755,
            'address' => 'Desa Bawu, Jepara'
        ]);

        Location::create([
            'name' => 'Apotek Sehat Selalu',
            'category_id' => $kategori_kesehatan,
            'description' => 'Fasilitas Kesehatan dan Farmasi',
            'latitude' => -6.628984681,
            'longitude' => 110.7241831,
            'address' => 'Jl. Raya Bawu, Jepara'
        ]);
    }
}
