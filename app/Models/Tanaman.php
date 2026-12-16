<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Tanaman extends Model
{
    protected $table = 'tanaman';

    protected $fillable = [
        'gambar', 'gambar_data', 'gambar_mime',
        'nama_tanaman', 'jenis', 'umur', 'lokasi_penanaman', 'jenis_perawatan',
    ];

    
    public function scopeRingkas(Builder $query): Builder
    {
        return $query->select([
            'id', 'gambar', 'gambar_mime', 'nama_tanaman', 'jenis', 'umur',
            'lokasi_penanaman', 'jenis_perawatan', 'created_at', 'updated_at',
        ]);
    }

    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar_mime) {
            return route('tanaman.gambar', [
                'id' => $this->id,
                'v'  => $this->updated_at?->timestamp,
            ], false);
        }

        return $this->gambar ? asset('storage/'.$this->gambar) : null;
    }
}