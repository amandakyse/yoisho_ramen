<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class KitchenController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with([
            'detailPesanan.menu',
            'pembayaran'
        ])
            ->where('status_pesanan', 'diproses')
            ->latest()
            ->get();

        return view('kitchen.dashboard', compact('pesanan'));
    }

    public function selesai($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status_pesanan !== 'diproses') {
            abort(422, 'Pesanan tidak sedang diproses.');
        }

        $pesanan->update([
            'status_pesanan' => 'selesai',
        ]);

        return back()->with(
            'success',
            'Pesanan berhasil diselesaikan.'
        );
    }
}
