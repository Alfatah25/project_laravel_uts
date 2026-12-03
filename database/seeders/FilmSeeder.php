<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        Film::insert([
            ['bioskop_id' => 1, 'kode_film' => 'FLM-01', 'judul_film' => 'Agak Laen 2', 'genre' => 'Komedi', 'sutradara' => 'Muhadkly Acho', 'durasi_menit' => 119, 'rating_usia' => '13+', 'harga_tiket' => 45000, 'jam_tayang' => '14:30 WIB', 'created_at' => now(), 'updated_at' => now()],
            ['bioskop_id' => 1, 'kode_film' => 'FLM-02', 'judul_film' => 'Interstellar', 'genre' => 'Sci-Fi', 'sutradara' => 'Christopher Nolan', 'durasi_menit' => 169, 'rating_usia' => '13+', 'harga_tiket' => 50000, 'jam_tayang' => '19:00 WIB', 'created_at' => now(), 'updated_at' => now()],
            ['bioskop_id' => 2, 'kode_film' => 'FLM-03', 'judul_film' => 'Pengabdi Setan 3', 'genre' => 'Horor', 'sutradara' => 'Joko Anwar', 'durasi_menit' => 125, 'rating_usia' => '17+', 'harga_tiket' => 40000, 'jam_tayang' => '21:15 WIB', 'created_at' => now(), 'updated_at' => now()],
            ['bioskop_id' => 2, 'kode_film' => 'FLM-04', 'judul_film' => 'Inside Out 2', 'genre' => 'Animasi', 'sutradara' => 'Kelsey Mann', 'durasi_menit' => 96, 'rating_usia' => 'SU', 'harga_tiket' => 40000, 'jam_tayang' => '13:00 WIB', 'created_at' => now(), 'updated_at' => now()],
            ['bioskop_id' => 3, 'kode_film' => 'FLM-05', 'judul_film' => 'Dune: Part Two', 'genre' => 'Action / Sci-Fi', 'sutradara' => 'Denis Villeneuve', 'durasi_menit' => 166, 'rating_usia' => '13+', 'harga_tiket' => 55000, 'jam_tayang' => '16:45 WIB', 'created_at' => now(), 'updated_at' => now()],
            ['bioskop_id' => 3, 'kode_film' => 'FLM-06', 'judul_film' => 'Bolehkah Sekali Saja Kumenangis', 'genre' => 'Drama', 'sutradara' => 'Reko Dwianto', 'durasi_menit' => 101, 'rating_usia' => '17+', 'harga_tiket' => 45000, 'jam_tayang' => '18:30 WIB', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}