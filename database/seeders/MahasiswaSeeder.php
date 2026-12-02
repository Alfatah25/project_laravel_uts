<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::insert([
            [
                'prodi_id' => 1, 'nim' => '240402071', 'nama_lengkap' => 'Nanda Dean',
                'jenis_kelamin' => 'Laki-laki', 'tempat_lahir' => 'Pekanbaru', 'tanggal_lahir' => '2004-05-12',
                'alamat' => 'Jl. Tuanku Tambusai, Pekanbaru', 'no_hp' => '081234567801',
                'email' => '240402071@student.umri.ac.id', 'angkatan' => '2024',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prodi_id' => 1, 'nim' => '240402065', 'nama_lengkap' => 'Al Fatah',
                'jenis_kelamin' => 'Laki-laki', 'tempat_lahir' => 'Pekanbaru', 'tanggal_lahir' => '2004-08-20',
                'alamat' => 'Jl. HR. Soebrantas, Pekanbaru', 'no_hp' => '081234567802',
                'email' => '240402065@student.umri.ac.id', 'angkatan' => '2024',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prodi_id' => 2, 'nim' => '240402003', 'nama_lengkap' => 'Siti Rahmawati',
                'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Dumai', 'tanggal_lahir' => '2004-07-22',
                'alamat' => 'Jl. Sudirman No. 45, Pekanbaru', 'no_hp' => '081234567803',
                'email' => 'siti.rahma@student.umri.ac.id', 'angkatan' => '2024',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prodi_id' => 2, 'nim' => '240402004', 'nama_lengkap' => 'Ahmad Fauzi',
                'jenis_kelamin' => 'Laki-laki', 'tempat_lahir' => 'Kampar', 'tanggal_lahir' => '2004-03-15',
                'alamat' => 'Jl. Garuda Sakti Km. 3, Pekanbaru', 'no_hp' => '081234567804',
                'email' => 'ahmad.fauzi@student.umri.ac.id', 'angkatan' => '2024',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prodi_id' => 3, 'nim' => '240402005', 'nama_lengkap' => 'Rizky Pratama',
                'jenis_kelamin' => 'Laki-laki', 'tempat_lahir' => 'Siak', 'tanggal_lahir' => '2003-11-08',
                'alamat' => 'Jl. Arifin Achmad No. 88, Pekanbaru', 'no_hp' => '081234567805',
                'email' => 'rizky.pratama@student.umri.ac.id', 'angkatan' => '2023',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'prodi_id' => 1, 'nim' => '240402006', 'nama_lengkap' => 'Aulia Putri',
                'jenis_kelamin' => 'Perempuan', 'tempat_lahir' => 'Bengkalis', 'tanggal_lahir' => '2004-09-10',
                'alamat' => 'Jl. Paus No. 14, Pekanbaru', 'no_hp' => '081234567806',
                'email' => 'aulia.putri@student.umri.ac.id', 'angkatan' => '2024',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
