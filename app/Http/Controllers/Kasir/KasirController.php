<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\HasilSpk;
use App\Services\FuzzyTsukamotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with([
            'customer',
            'detailPesanan.menu',
            'pembayaran'
        ])
            ->where(function ($query) {
                $query->where('status_pesanan', 'menunggu_pembayaran')
                    ->orWhereHas('pembayaran', function ($pembayaran) {
                        $pembayaran->where('status_pembayaran', 'berhasil');
                    });
            })
            ->latest()
            ->get();

        return view('kasir.dashboard', compact('pesanan'));
    }

    public function bayar(
        Request $request,
        $id,
        FuzzyTsukamotoService $fuzzy
    ) {
        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,qris',
            'jumlah_bayar' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $id, $fuzzy) {

            $pesanan = Pesanan::where('id_pesanan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status_pesanan !== 'menunggu_pembayaran') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pesanan ini sudah diproses atau tidak menunggu pembayaran.',
                ]);
            }

            $sudahDibayar = Pembayaran::where(
                'id_pesanan',
                $pesanan->id_pesanan
            )
                ->where('status_pembayaran', 'berhasil')
                ->exists();

            if ($sudahDibayar) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pesanan ini sudah memiliki pembayaran berhasil.',
                ]);
            }

            if ((float) $request->jumlah_bayar < (float) $pesanan->total_harga) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Jumlah pembayaran kurang dari total pesanan.',
                ]);
            }

            $idPegawai = session('pegawai_id');

            if (!$idPegawai) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Sesi login Kasir tidak ditemukan.',
                ]);
            }

            $pesanan->load('detailPesanan.menu.resep.bahanBaku');

            if ($pesanan->detailPesanan->isEmpty()) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Detail pesanan tidak ditemukan.',
                ]);
            }

            // Menghitung total kebutuhan bahan baku.
            $kebutuhanBahan = [];

            foreach ($pesanan->detailPesanan as $detail) {

                $menu = $detail->menu;

                if (!$menu || $menu->resep->isEmpty()) {
                    throw ValidationException::withMessages([
                        'pembayaran' =>
                            'Menu ' . ($menu->nama_menu ?? 'tidak ditemukan') .
                            ' belum memiliki resep. Lengkapi resep sebelum pembayaran.',
                    ]);
                }

                foreach ($menu->resep as $resep) {

                    if (!$resep->bahanBaku) {
                        throw ValidationException::withMessages([
                            'pembayaran' => 'Data bahan baku pada resep tidak ditemukan.',
                        ]);
                    }

                    $idBahan = $resep->id_bahan;

                    $jumlahDibutuhkan =
                        (float) $resep->jumlah_bahan *
                        (int) $detail->jumlah;

                    if (!isset($kebutuhanBahan[$idBahan])) {
                        $kebutuhanBahan[$idBahan] = 0;
                    }

                    $kebutuhanBahan[$idBahan] += $jumlahDibutuhkan;
                }
            }

            // Mengunci bahan baku agar tidak diproses bersamaan.
            $bahanBaku = BahanBaku::whereIn(
                'id_bahan',
                array_keys($kebutuhanBahan)
            )
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            // Memeriksa stok sebelum pengurangan.
            foreach ($kebutuhanBahan as $idBahan => $jumlah) {

                $bahan = $bahanBaku->get($idBahan);

                if (!$bahan) {
                    throw ValidationException::withMessages([
                        'pembayaran' => 'Bahan baku tidak ditemukan.',
                    ]);
                }

                if ((float) $bahan->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'pembayaran' =>
                            'Stok ' . $bahan->nama_bahan .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $bahan->stok . ' ' . $bahan->satuan . '.',
                    ]);
                }
            }

            // Mencatat pembayaran berhasil.
            Pembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'metode_pembayaran' => $request->metode_pembayaran,
                'jumlah_bayar' => $request->jumlah_bayar,
                'waktu_pembayaran' => now(),
                'status_pembayaran' => 'berhasil',
            ]);

            // Mengurangi stok setelah pembayaran berhasil.
            foreach ($kebutuhanBahan as $idBahan => $jumlah) {

                $bahan = $bahanBaku->get($idBahan);

                $bahan->update([
                    'stok' => (float) $bahan->stok - $jumlah,
                ]);
            }

            // Mengubah status pesanan.
            $pesanan->update([
                'id_pegawai' => $idPegawai,
                'status_pesanan' => 'diproses',
            ]);

            // Mengambil menu yang perlu dihitung ulang SPK-nya.
            $daftarMenu = Menu::with([
                'resep.bahanBaku'
            ])
                ->whereHas('resep')
                ->where(function ($query) {
                    $query->where('estimasi_permintaan', '>', 0)
                        ->orWhereHas('hasilSpk');
                })
                ->get();

            foreach ($daftarMenu as $menu) {

                $kapasitasAktual = $fuzzy->hitungKapasitas($menu);

                $estimasi = (float) $menu->estimasi_permintaan;

                // Menghitung ulang Fuzzy Tsukamoto.
                $hasil = $fuzzy->hitung(
                    $kapasitasAktual,
                    $estimasi
                );

                HasilSpk::updateOrCreate(
                    [
                        'id_menu' => $menu->id_menu,
                    ],
                    [
                        'kapasitas_produksi' => $kapasitasAktual,
                        'estimasi_permintaan' => $estimasi,
                        'indeks_ketersediaan' => $hasil['indeks_ketersediaan'],
                        'status_ketersediaan' => $hasil['status_ketersediaan'],
                        'waktu_perhitungan' => now(),
                    ]
                );

                $menu->update([
                    'status_ketersediaan' => $hasil['status_ketersediaan'],
                ]);
            }
        });

        // Setelah pembayaran berhasil, langsung buka halaman struk.
        // Pengurangan stok dan perhitungan SPK tidak dijalankan ulang.
        return redirect()->route('kasir.struk', $id);
    }

    // Menampilkan struk untuk pesanan yang pembayarannya berhasil.
    // Fungsi ini hanya membaca data.
    public function struk($id)
    {
        $pesanan = Pesanan::with([
            'customer',
            'detailPesanan.menu'
        ])
            ->where('id_pesanan', $id)
            ->firstOrFail();

        $pembayaran = Pembayaran::where(
            'id_pesanan',
            $pesanan->id_pesanan
        )
            ->where('status_pembayaran', 'berhasil')
            ->orderByDesc('waktu_pembayaran')
            ->firstOrFail();

        return view('kasir.struk', compact('pesanan', 'pembayaran'));
    }
}
