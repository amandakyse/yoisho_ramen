<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\KategoriMenu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $daftarMenu = [
            'Ramen' => [
                ['Hakata Ramen', 23000],
                ['Tantan Ramen', 23000],
                ['Kare Ramen', 23000],
                ['Chizu Ramen', 25000],
                ['Tomyum Ramen', 23000],
                ['Miso Ramen', 23000],
                ['Brown Buttercorn Ramen', 27000],
            ],

            'Topping' => [
                ['Chicken Katsu', 8000],
                ['Chicken karage', 8000],
                ['Ebi Furai', 10000],
                ['Sosis Goreng', 5000],
                ['Crispy Enoki', 6000],
            ],

            'Dry Ramen' => [
                ['Ikura Dry Ramen Original', 15000],
                ['Ikura Dry Ramen Spicy', 17000],
                ['Ikura Dry Ramen Chizu', 20000],
            ],

            'Sushi' => [
                ['California Roll', 15000],
                ['Crispy California Roll', 17000],
                ['Spicy Chicken Roll', 17000],
                ['Dragon Roll', 18000],
                ['Tempura Roll', 22000],
            ],

            'Side Dish & Dessert' => [
                ['Sosis Goreng', 15000],
                ['Dimsum Mix', 16000],
                ['Corn Ribs', 12000],
                ['Japanese Corndog', 15000],
                ['Moza Japanese Corndog', 18000],
                ['Crispy Enoki', 12000],
                ['Caramel Pudding', 10000],
                ['Choco Crumble Pudding', 12000],
            ],

            'Rice Menu' => [
                ['Tamago Katsu', 25000],
                ['Katsu Donburi', 22000],
                ['Karage Donburi', 22000],
                ['Champignon Beef Teriyaki', 27000],
                ['Beef Enoki Roll', 25000],
            ],

            'Tendon Rice' => [
                [
                    'Super Ozawa Tendon',
                    37000,
                    '4 pcs prawn tempura, vegetables tempura, onsen egg steam rice, donburi sauce miso soup'
                ],
                [
                    'Medium Tendon',
                    30000,
                    '2 pcs prawn tempura, vegetables tempura, onsen egg steam rice donburi sauce miso soup'
                ],
                [
                    'Tori Tendon',
                    30000,
                    '1 pcs Chicken Tempura, vegetables tempura, onsen egg steam rice, donburi sauce, miso soup'
                ],
            ],

            'Milkbase' => [
                ['Milky Melon', 18000],
                ['Milky Banana', 18000],
                ['Milky Strawberry', 18000],
                ['Swiss Choco', 20000],
                ['Mathca', 20000],
                ['Red Velvet', 18000],
            ],

            'Refresher' => [
                ['Orange Squash', 15000],
                ['Mango Squash', 15000],
                ['Lychee Squash', 17000],
                ['Ocean Blue', 17000],
                ['Strawberry Squash', 15000],
            ],

            'Tea Base' => [
                ['Peach Tea', 15000],
                ['Lemon Tea', 15000],
                ['Lychee Tea', 16000],
                ['Iced Tea', 10000],
                ['Plain Tea', 6000],
                ['Mineral Water', 4000],
            ],

            'Coffee Base' => [
                ['IKURA', 20000],
                ['IKURA AREN', 20000],
                ['IKURA HAZELNUT', 22000],
                ['IKURA SIGNATURE', 25000],
                ['AMERICANO', 15000],
            ],
        ];

        foreach ($daftarMenu as $namaKategori => $menus) {
            $kategori = KategoriMenu::where(
                'nama_kategori',
                $namaKategori
            )->firstOrFail();

            foreach ($menus as $dataMenu) {
                Menu::firstOrCreate(
                    [
                        'id_kategori' => $kategori->id_kategori,
                        'nama_menu' => $dataMenu[0],
                    ],
                    [
                        'harga' => $dataMenu[1],
                        'deskripsi' => $dataMenu[2] ?? null,
                        'gambar' => null,
                        'status_ketersediaan' => 'tersedia',
                    ]
                );
            }
        }
    }
}
