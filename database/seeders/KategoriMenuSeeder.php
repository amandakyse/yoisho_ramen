<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriMenu;

class KategoriMenuSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = [
            'Ramen',
            'Topping',
            'Dry Ramen',
            'Sushi',
            'Side Dish & Dessert',
            'Rice Menu',
            'Tendon Rice',
            'Milkbase',
            'Refresher',
            'Tea Base',
            'Coffee Base',
        ];

        foreach ($daftarKategori as $namaKategori) {
            KategoriMenu::firstOrCreate([
                'nama_kategori' => $namaKategori,
            ]);
        }
    }
}
