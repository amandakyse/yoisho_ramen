<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class KitchenController extends Controller
{
    // MENAMPILKAN PESANAN YANG SUDAH DIBAYAR
    public function index()
    {
        $pesanan = Pesanan::with([
            'customer',
            'detailPesanan.menu',
            'pembayaran'
        ])
            ->where('status_pesanan', 'diproses')
            ->latest()
            ->get();

        return view('kitchen.dashboard', compact('pesanan'));
    }

    // MENYELESAIKAN PESANAN
    public function selesai($id)
    {
        DB::transaction(function () use ($id) {

            $pesanan = Pesanan::where('id_pesanan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status_pesanan !== 'diproses') {
                abort(422, 'Pesanan tidak sedang diproses.');
            }

            $pesanan->update([
                'status_pesanan' => 'selesai',
            ]);
        });

        return back()->with(
            'success',
            'Pesanan berhasil diselesaikan.'
        );
    }
}
