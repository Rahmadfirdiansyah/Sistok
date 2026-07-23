<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'ATK', 'deskripsi' => 'Alat tulis kantor dan perlengkapan administrasi.'],
            ['nama' => 'Elektronik', 'deskripsi' => 'Perangkat elektronik dan aksesorisnya.'],
            ['nama' => 'Furniture', 'deskripsi' => 'Perabot kantor seperti meja, kursi, lemari.'],
            ['nama' => 'Kebersihan', 'deskripsi' => 'Perlengkapan kebersihan ruangan dan toilet.'],
            ['nama' => 'Umum', 'deskripsi' => 'Barang-barang kebutuhan umum kantor.'],
        ];

        foreach ($data as $item) {
            Kategori::firstOrCreate(['nama' => $item['nama']], $item);
        }
    }
}
