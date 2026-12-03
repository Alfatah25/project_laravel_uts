<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bioskop;

class BioskopSeeder extends Seeder
{
    public function run(): void
    {
        Bioskop::insert([
            ['kode_bioskop' => 'XXI-SKA', 'nama_bioskop' => 'Cinema XXI SKA', 'lokasi_mall' => 'Mal SKA Lt. 3', 'kota' => 'Pekanbaru', 'jumlah_studio' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['kode_bioskop' => 'CGV-TP', 'nama_bioskop' => 'CGV Transmart', 'lokasi_mall' => 'Transmart Lt. 4', 'kota' => 'Pekanbaru', 'jumlah_studio' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['kode_bioskop' => 'CP-LW', 'nama_bioskop' => 'Cinepolis Living World', 'lokasi_mall' => 'Living World Lt. 2', 'kota' => 'Pekanbaru', 'jumlah_studio' => 7, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}