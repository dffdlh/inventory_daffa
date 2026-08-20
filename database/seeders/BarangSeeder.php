<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::create([
            'gambar' => 'sepatu.jpg',
            'nama_barang' => 'White Solar Blue',
            'id_jenis' => 1,
            'harga_beli' => 15000000,
            'harga_jual' => 20000000,
            'stok' => 80,
        ]);
    }
}
