<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'prodi_id', 'nim', 'nama_lengkap', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_hp', 'email', 'angkatan'
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }
}