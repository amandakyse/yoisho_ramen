<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BahanBaku;

class BahanBakuDummySeeder extends Seeder
{
    public function run(): void
    {
        $bahanBaku = [
            [
                'nama_bahan' => 'Beras Jepang',
                'satuan' => 'kg',
                'stok' => 15,
                'stok_minimum' => 5,
            ],
            [
                'nama_bahan' => 'Gula',
                'satuan' => 'kg',
                'stok' => 10,
                'stok_minimum' => 3,
            ],
            [
                'nama_bahan' => 'Kopi Bubuk',
                'satuan' => 'kg',
                'stok' => 5,
                'stok_minimum' => 2,
            ],
            [
                'nama_bahan' => 'Matcha Powder',
                'satuan' => 'kg',
                'stok' => 3,
                'stok_minimum' => 1,
            ],
            [
                'nama_bahan' => 'Cokelat Bubuk',
                'satuan' => 'kg',
                'stok' => 4,
                'stok_minimum' => 1,
            ],
            [
                'nama_bahan' => 'Krimer',
                'satuan' => 'liter',
                'stok' => 8,
                'stok_minimum' => 2,
            ],
            [
                'nama_bahan' => 'Saus Teriyaki',
                'satuan' => 'liter',
                'stok' => 6,
                'stok_minimum' => 2,
            ],
            [
                'nama_bahan' => 'Nori',
                'satuan' => 'pack',
                'stok' => 10,
                'stok_minimum' => 3,
            ],
            [
                'nama_bahan' => 'Tepung Roti',
                'satuan' => 'kg',
                'stok' => 5,
                'stok_minimum' => 2,
            ],
            [
                'nama_bahan' => 'Minyak Goreng',
                'satuan' => 'liter',
                'stok' => 12,
                'stok_minimum' => 4,
            ],
        ];

        foreach ($bahanBaku as $bahan) {
            BahanBaku::firstOrCreate(
                ['nama_bahan' => $bahan['nama_bahan']],
                $bahan
            );
        }
    }
}
