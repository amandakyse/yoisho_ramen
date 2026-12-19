<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\Customer;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\HasilSpk;

class CustomerController extends Controller
{
    /**
     * Mengambil status dari hasil SPK terbaru.
     * Menu tanpa hasil SPK tidak boleh otomatis dianggap tersedia.
     */
    private function statusSpk(Menu $menu): string
    {
        $hasil = HasilSpk::where('id_menu', $menu->id_menu)
            ->orderByDesc('waktu_perhitungan')
            ->orderByDesc('id_hasil_spk')
            ->first();

        if (!$hasil) {
            return 'belum_dihitung';
        }

        return strtolower(trim((string) $hasil->status_ketersediaan));
    }

    /**
     * Menentukan apakah menu masih boleh dipesan.
     */
    private function menuBisaDipesan($status): bool
    {
        $status = strtolower(trim((string) $status));
        $status = str_replace([' ', '-'], '_', $status);

        return in_array($status, [
            'tersedia',
            'available',
            'terbatas',
            'limited',
        ], true);
    }

    /**
     * Menampilkan halaman menu Customer.
     */
    public function index(Request $request)
    {
        $kategori = KategoriMenu::with('menu')->get();

        $query = Menu::with('kategori');

        if ($request->filled('search')) {
            $query->where(
                'nama_menu',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $menu = $query->orderBy('nama_menu')->get();

        // Ambil hasil SPK terbaru untuk seluruh menu yang ditampilkan.
        $hasilSpk = HasilSpk::whereIn(
            'id_menu',
            $menu->pluck('id_menu')
        )
            ->orderByDesc('waktu_perhitungan')
            ->orderByDesc('id_hasil_spk')
            ->get()
            ->unique('id_menu')
            ->keyBy('id_menu');

        // Gunakan status SPK sebagai status yang ditampilkan Customer.
        foreach ($menu as $item) {
            $hasil = $hasilSpk->get($item->id_menu);

            $item->status_ketersediaan = $hasil
                ? $hasil->status_ketersediaan
                : 'belum_dihitung';
        }

        return view('customer.menu', compact('kategori', 'menu'));
    }

    /**
     * Detail menu.
     */
    public function detail($id)
    {
        $menu = Menu::with('kategori')->findOrFail($id);

        $menu->status_ketersediaan = $this->statusSpk($menu);

        return response()->json($menu);
    }

    /**
     * Menampilkan keranjang.
     */
    public function keranjang()
    {
        $keranjang = session()->get('keranjang', []);

        return view('customer.keranjang', compact('keranjang'));
    }

    /**
     * Menambahkan menu ke keranjang.
     */
    public function tambahKeranjang($id)
    {
        $menu = Menu::findOrFail($id);
        $status = $this->statusSpk($menu);

        if (!$this->menuBisaDipesan($status)) {
            return redirect()
                ->route('customer.menu')
                ->with(
                    'error',
                    'Menu ' . $menu->nama_menu .
                    ' belum tersedia untuk dipesan berdasarkan hasil SPK.'
                );
        }

        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah']++;
        } else {
            $keranjang[$id] = [
                'id_menu' => $menu->id_menu,
                'nama_menu' => $menu->nama_menu,
                'harga' => $menu->harga,
                'jumlah' => 1,
            ];
        }

        session()->put('keranjang', $keranjang);

        return redirect()
            ->route('customer.keranjang')
            ->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    /**
     * Mengubah jumlah menu di keranjang.
     */
    public function ubahJumlah(Request $request, $id)
    {
        $request->validate([
            'aksi' => 'required|in:tambah,kurang',
        ]);

        $keranjang = session()->get('keranjang', []);

        if (!isset($keranjang[$id])) {
            return redirect()->route('customer.keranjang');
        }

        if ($request->aksi === 'tambah') {
            $keranjang[$id]['jumlah']++;
        } elseif ($keranjang[$id]['jumlah'] > 1) {
            $keranjang[$id]['jumlah']--;
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('customer.keranjang');
    }

    /**
     * Menghapus menu dari keranjang.
     */
    public function hapusKeranjang($id)
    {
        $keranjang = session()->get('keranjang', []);

        unset($keranjang[$id]);

        session()->put('keranjang', $keranjang);

        return redirect()
            ->route('customer.keranjang')
            ->with('success', 'Menu berhasil dihapus dari keranjang.');
    }

    /**
     * Menampilkan halaman checkout.
     */
    public function checkout()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        return view('customer.checkout', compact('keranjang'));
    }

    /**
     * Memproses konfirmasi checkout.
     */
    public function konfirmasiCheckout(Request $request)
    {
        $request->validate([
            'nama_customer' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'nomor_meja' => 'required|string|max:20',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        $idMenu = array_column($keranjang, 'id_menu');

        $daftarMenu = Menu::whereIn('id_menu', $idMenu)
            ->get()
            ->keyBy('id_menu');

        if ($daftarMenu->count() !== count($keranjang)) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Ada menu yang sudah tidak tersedia.');
        }

        // Periksa kembali hasil SPK sebelum pesanan dibuat.
        foreach ($keranjang as $item) {
            $menu = $daftarMenu->get($item['id_menu']);

            if (
                !$menu ||
                !$this->menuBisaDipesan($this->statusSpk($menu))
            ) {
                return redirect()
                    ->route('customer.keranjang')
                    ->with(
                        'error',
                        'Menu ' . ($item['nama_menu'] ?? '') .
                        ' sudah tidak tersedia berdasarkan hasil SPK.'
                    );
            }

            if (
                !isset($item['jumlah']) ||
                !is_numeric($item['jumlah']) ||
                $item['jumlah'] < 1
            ) {
                return redirect()
                    ->route('customer.keranjang')
                    ->with('error', 'Jumlah pesanan tidak valid.');
            }
        }

        try {
            $pesanan = DB::transaction(function () use (
                $request,
                $keranjang,
                $daftarMenu
            ) {
                $customer = Customer::create([
                    'nama_customer' => $request->nama_customer,
                    'no_hp' => $request->no_hp,
                ]);

                $totalHarga = 0;

                foreach ($keranjang as $item) {
                    $menu = $daftarMenu->get($item['id_menu']);
                    $totalHarga += $menu->harga * $item['jumlah'];
                }

                $pesanan = Pesanan::create([
                    'id_customer' => $customer->id_customer,
                    'id_pegawai' => null,
                    'nomor_pesanan' => 'YSH-' .
                        now()->format('ymd') . '-' .
                        strtoupper(Str::random(5)),
                    'nomor_meja' => $request->nomor_meja,
                    'total_harga' => $totalHarga,
                    'status_pesanan' => 'menunggu_pembayaran',
                    'waktu_pesanan' => now(),
                    'catatan' => $request->catatan,
                ]);

                foreach ($keranjang as $item) {
                    $menu = $daftarMenu->get($item['id_menu']);

                    DetailPesanan::create([
                        'id_pesanan' => $pesanan->id_pesanan,
                        'id_menu' => $menu->id_menu,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $menu->harga,
                        'subtotal' => $menu->harga * $item['jumlah'],
                    ]);
                }

                return $pesanan;
            });

            session()->forget('keranjang');

            return redirect()
                ->route('customer.menu')
                ->with(
                    'success',
                    'Pesanan berhasil dibuat! Nomor pesanan: ' .
                    $pesanan->nomor_pesanan .
                    '. Silakan lakukan pembayaran di kasir.'
                );

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pesanan gagal dibuat. Silakan coba kembali. Detail: ' .
                    $e->getMessage()
                );
        }
    }
}
