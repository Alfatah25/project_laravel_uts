<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Film extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'bioskop_id', 'kode_film', 'judul_film', 'genre',
        'sutradara', 'durasi_menit', 'rating_usia', 'harga_tiket', 'jam_tayang'
    ];

    public function bioskop()
    {
        return $this->belongsTo(Bioskop::class);
    }
}