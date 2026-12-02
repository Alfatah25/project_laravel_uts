<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prodi;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        Prodi::insert([
            ['kode_prodi' => 'TI', 'nama_prodi' => 'Teknik Informatika', 'fakultas' => 'Ilmu Komputer', 'jenjang' => 'S1', 'akreditasi' => 'Baik Sekali', 'created_at' => now(), 'updated_at' => now()],
            ['kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi', 'fakultas' => 'Ilmu Komputer', 'jenjang' => 'S1', 'akreditasi' => 'Baik Sekali', 'created_at' => now(), 'updated_at' => now()],
            ['kode_prodi' => 'MI', 'nama_prodi' => 'Manajemen Informatika', 'fakultas' => 'Ilmu Komputer', 'jenjang' => 'D3', 'akreditasi' => 'Baik', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}