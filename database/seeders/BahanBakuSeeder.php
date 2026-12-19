<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BahanBaku;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $bahanBaku = [
            [
                'nama_bahan' => 'Mie Ramen',
                'satuan' => 'porsi',
                'stok' => 100,
                'stok_minimum' => 20,
            ],
            [
                'nama_bahan' => 'Daging Ayam',
                'satuan' => 'kg',
                'stok' => 15,
                'stok_minimum' => 5,
            ],
            [
                'nama_bahan' => 'Daging Sapi',
                'satuan' => 'kg',
                'stok' => 12,
                'stok_minimum' => 4,
            ],
            [
                'nama_bahan' => 'Udang',
                'satuan' => 'kg',
                'stok' => 8,
                'stok_minimum' => 3,
            ],
            [
                'nama_bahan' => 'Telur',
                'satuan' => 'butir',
                'stok' => 100,
                'stok_minimum' => 25,
            ],
            [
                'nama_bahan' => 'Tepung Terigu',
                'satuan' => 'kg',
                'stok' => 10,
                'stok_minimum' => 3,
            ],
            [
                'nama_bahan' => 'Beras',
                'satuan' => 'kg',
                'stok' => 25,
                'stok_minimum' => 8,
            ],
            [
                'nama_bahan' => 'Keju',
                'satuan' => 'kg',
                'stok' => 6,
                'stok_minimum' => 2,
            ],
            [
                'nama_bahan' => 'Susu',
                'satuan' => 'liter',
                'stok' => 20,
                'stok_minimum' => 5,
            ],
            [
                'nama_bahan' => 'Sayuran',
                'satuan' => 'kg',
                'stok' => 15,
                'stok_minimum' => 5,
            ],
            [
                'nama_bahan' => 'Jamur Enoki',
                'satuan' => 'pack',
                'stok' => 3,
                'stok_minimum' => 5,
            ],
            [
                'nama_bahan' => 'Sosis',
                'satuan' => 'pack',
                'stok' => 12,
                'stok_minimum' => 4,
            ],
            [
                'nama_bahan' => 'Bumbu Ramen',
                'satuan' => 'pack',
                'stok' => 18,
                'stok_minimum' => 5,
            ],
            [
                'nama_bahan' => 'Teh',
                'satuan' => 'pack',
                'stok' => 10,
                'stok_minimum' => 3,
            ],
            [
                'nama_bahan' => 'Sirup Minuman',
                'satuan' => 'botol',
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
