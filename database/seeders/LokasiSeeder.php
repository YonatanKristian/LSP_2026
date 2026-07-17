<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use Illuminate\Database\Seeder;

class LokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lokasi::create([
            'id' => 1,
            'nama_lokasi' => 'Stadion Utama',
            'aktif' => 'Y',
            'alamat' => 'Gelora Bung Karno, Jl. Pintu Satu Senayan',
            'kota' => 'Jakarta Pusat',
            'provinsi' => 'DKI Jakarta',
            'kapasitas' => 80000,
            'deskripsi' => 'Stadion olahraga utama nasional.',
        ]);

        Lokasi::create([
            'id' => 2,
            'nama_lokasi' => 'Galeri Seni Kota',
            'aktif' => 'Y',
            'alamat' => 'Jl. Braga No. 15',
            'kota' => 'Bandung',
            'provinsi' => 'Jawa Barat',
            'kapasitas' => 500,
            'deskripsi' => 'Galeri seni rupa perkotaan modern.',
        ]);

        Lokasi::create([
            'id' => 3,
            'nama_lokasi' => 'Taman Kota',
            'aktif' => 'Y',
            'alamat' => 'Jl. Diponegoro No. 22',
            'kota' => 'Surabaya',
            'provinsi' => 'Jawa Timur',
            'kapasitas' => 2000,
            'deskripsi' => 'Area outdoor rindang cocok untuk festival taman.',
        ]);
    }
}
