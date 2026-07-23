<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Supplier;
use App\Models\Satuan;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangs = [
            ['kode' => 'BRG-0001', 'nama' => 'Kertas A4 80gr',      'kategori' => 'ATK',        'lokasi' => 'Gudang Utama', 'satuan' => 'rim',   'stok' => 3,   'min_stok' => 10],
            ['kode' => 'BRG-0002', 'nama' => 'Tinta Printer',       'kategori' => 'ATK',        'lokasi' => 'Gudang Utama', 'satuan' => 'botol', 'stok' => 2,   'min_stok' => 5],
            ['kode' => 'BRG-0003', 'nama' => 'Spidol Whiteboard',   'kategori' => 'ATK',        'lokasi' => 'Lemari DCO',   'satuan' => 'pcs',   'stok' => 8,   'min_stok' => 6],
            ['kode' => 'BRG-0004', 'nama' => 'Baterai AA',          'kategori' => 'Elektronik', 'lokasi' => 'Lemari DCO',   'satuan' => 'pak',   'stok' => 6,   'min_stok' => 5],
            ['kode' => 'BRG-0005', 'nama' => 'Isolasi Bening',      'kategori' => 'Umum',       'lokasi' => 'Rak Fiber',    'satuan' => 'roll',  'stok' => 4,   'min_stok' => 3],
            ['kode' => 'BRG-0006', 'nama' => 'Sabun Cuci Tangan',   'kategori' => 'Kebersihan', 'lokasi' => 'Rak Fiber',    'satuan' => 'botol', 'stok' => 24,  'min_stok' => 10],
            ['kode' => 'BRG-0007', 'nama' => 'Kursi Kantor',        'kategori' => 'Furniture',  'lokasi' => 'Gudang Utama', 'satuan' => 'unit',  'stok' => 15,  'min_stok' => 5],
            ['kode' => 'BRG-0008', 'nama' => 'Staples',             'kategori' => 'ATK',        'lokasi' => 'Gudang Utama', 'satuan' => 'box',   'stok' => 30,  'min_stok' => 10],
            ['kode' => 'BRG-0009', 'nama' => 'Penggaris 30cm',      'kategori' => 'ATK',        'lokasi' => 'Gudang Utama', 'satuan' => 'pcs',   'stok' => 20,  'min_stok' => 10],
            ['kode' => 'BRG-0010', 'nama' => 'Lampu LED 10W',       'kategori' => 'Elektronik', 'lokasi' => 'Lemari DCO',   'satuan' => 'pcs',   'stok' => 50,  'min_stok' => 20],
        ];
 
        foreach ($barangs as $b) {
            $kategoriId = Kategori::where('nama', $b['kategori'])->value('id');
            $lokasiId = Lokasi::where('nama', $b['lokasi'])->value('id');
            $satuanId = Satuan::where('nama', $b['satuan'])->value('id');
 
            if ($kategoriId && $lokasiId && $satuanId) {
                Barang::firstOrCreate(
                    ['kode' => $b['kode']],
                    [
                        'nama' => $b['nama'],
                        'kategori_id' => $kategoriId,
                        'lokasi_id' => $lokasiId,
                        'satuan_id' => $satuanId,
                        'stok' => $b['stok'],
                        'min_stok' => $b['min_stok'],
                    ]
                );
            }
        }
    }
}
 