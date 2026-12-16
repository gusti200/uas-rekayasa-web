<?php

namespace App\Console\Commands;

use App\Models\Tanaman;
use Illuminate\Console\Command;

class PindahkanGambar extends Command
{
    protected $signature = 'tanaman:pindahkan-gambar';
    protected $description = 'Pindahkan gambar lama ke database';

    public function handle(): int
    {
        foreach (Tanaman::whereNotNull('gambar')->whereNull('gambar_mime')->get() as $t) {
            $path = storage_path('app/public/'.$t->gambar);

            if (! is_file($path)) {
                $this->warn("ID {$t->id} ({$t->nama_tanaman}): file tidak ditemukan, upload ulang lewat web.");
                continue;
            }

            $t->update([
                'gambar_data' => base64_encode(file_get_contents($path)),
                'gambar_mime' => mime_content_type($path) ?: 'image/jpeg',
                'gambar'      => null,
            ]);
            $this->info("ID {$t->id}: dipindahkan.");
        }

        return self::SUCCESS;
    }
}