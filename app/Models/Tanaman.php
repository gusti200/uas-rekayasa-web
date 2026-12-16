<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanaman extends Model
{
    protected $table = 'tanaman';

    protected $fillable = [
        'gambar', 'nama_tanaman', 'jenis', 'umur', 'lokasi_penanaman', 'jenis_perawatan',
    ];
}
