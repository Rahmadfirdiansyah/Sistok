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
        $data = [
            ['nama' => 'Gudang Utama', 'deskripsi' => 'Tempat penyimpanan utama perangkat pasif dan aktif.'],
            ['nama' => 'Lemari DCO', 'deskripsi' => 'Penyimpanan perangkat khusus DCO / ruang server.'],
            ['nama' => 'Rak Fiber', 'deskripsi' => 'Penyimpanan khusus kabel fiber optic dan aksesoris.'],
            ['nama' => 'Meja Teknisi', 'deskripsi' => 'Area transit barang untuk perbaikan atau persiapan teknis.'],
        ];

        foreach ($data as $item) {
            Lokasi::firstOrCreate(['nama' => $item['nama']], $item);
        }
    }
}
