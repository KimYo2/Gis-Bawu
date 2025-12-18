<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VillageProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Read from GeoJSON file (Simulating User's Script Idea)
        $path = storage_path('app/geojson/batas_desa_bawu.geojson');

        if (file_exists($path)) {
            $geojson = json_decode(file_get_contents($path), true);
            $geoCoords = $geojson['features'][0]['geometry']['coordinates'][0];

            // Transform GeoJSON [Lng, Lat] to Leaflet [Lat, Lng]
            $coordinates = array_map(function ($point) {
                return [$point[1], $point[0]];
            }, $geoCoords);

            $description = 'Batas Wilayah dari GeoJSON';
        } else {
            // Fallback if file missing (Using previous logic)
            $coordinates = [
                [-6.6195, 110.7150],
                [-6.6210, 110.7300],
                [-6.6250, 110.7400],
                [-6.6350, 110.7380],
                [-6.6450, 110.7200],
                [-6.6400, 110.7050],
                [-6.6300, 110.7020],
                [-6.6250, 110.7100],
                [-6.6195, 110.7150],
            ];
            $description = 'Batas Wilayah Default (File GeoJSON tidak ditemukan)';
        }

        \App\Models\VillageProfile::truncate(); // Reset first

        \App\Models\VillageProfile::create([
            'name' => 'Desa Bawu',
            'description' => $description,
            'coordinates' => $coordinates,
            'color' => 'rgba(255, 0, 0, 0.55)'
        ]);
    }
}
