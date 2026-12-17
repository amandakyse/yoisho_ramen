<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['detailPesanan.menu', 'pembayaran'])
            ->where('status_pesanan', 'menunggu_pembayaran')
            ->latest()
            ->get();

        return view('kasir.dashboard', compact('pesanan'));
    }

    public function bayar(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,qris',
            'jumlah_bayar' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $id) {
            $pesanan = Pesanan::where('id_pesanan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status_pesanan !== 'menunggu_pembayaran') {
                abort(422, 'Pesanan tidak menunggu pembayaran.');
            }

            if ($request->jumlah_bayar < $pesanan->total_harga) {
                abort(422, 'Jumlah pembayaran kurang.');
            }

            Pembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'metode_pembayaran' => $request->metode_pembayaran,
                'jumlah_bayar' => $request->jumlah_bayar,
                'waktu_pembayaran' => now(),
                'status_pembayaran' => 'berhasil',
            ]);

            $pesanan->update([
                'status_pesanan' => 'diproses',
            ]);
        });

        return back()->with('success', 'Pembayaran berhasil diproses.');
    }
}
