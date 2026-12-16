<?php

namespace Database\Seeders;

use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $contoh = [
            ['Cabai Rawit', 'Sayuran buah', 4, 'Bedeng A', 'Penyiraman pagi dan sore'],
            ['Mangga Harum Manis', 'Pohon buah', 36, 'Kebun belakang', 'Pemupukan 3 bulan sekali'],
            ['Lidah Buaya', 'Tanaman obat', 12, 'Pot teras', 'Penyiraman seminggu dua kali'],
        ];

        foreach ($contoh as [$nama, $jenis, $umur, $lokasi, $rawat]) {
            Tanaman::create([
                'nama_tanaman' => $nama, 'jenis' => $jenis, 'umur' => $umur,
                'lokasi_penanaman' => $lokasi, 'jenis_perawatan' => $rawat,
            ]);
        }
    }
}
