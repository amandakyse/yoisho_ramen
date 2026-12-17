<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\BahanBaku;
use App\Models\Pesanan;
use App\Models\HasilSpk;

class OwnerController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();

        $totalKategori = KategoriMenu::count();

        $totalBahan = BahanBaku::count();

        $totalPesanan = Pesanan::count();

        $stokMenipis = BahanBaku::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->count();

        $hasilSpk = HasilSpk::with('menu')
            ->latest()
            ->get();

        return view('owner.dashboard', compact(
            'totalMenu',
            'totalKategori',
            'totalBahan',
            'totalPesanan',
            'stokMenipis',
            'hasilSpk'
        ));
    }
}
