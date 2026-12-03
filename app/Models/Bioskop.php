<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bioskop extends Model
{
    protected $fillable = ['kode_bioskop', 'nama_bioskop', 'lokasi_mall', 'kota', 'jumlah_studio'];

    public function films()
    {
        return $this->hasMany(Film::class);
    }
}