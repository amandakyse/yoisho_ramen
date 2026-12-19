<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\BahanBaku;
use App\Models\Pesanan;
use App\Models\HasilSpk;
use App\Models\Resep;
use App\Services\FuzzyTsukamotoService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OwnerController extends Controller
{
    // DASHBOARD OWNER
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
        )->get();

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

    // MENAMPILKAN DAFTAR ESTIMASI PERMINTAAN
    public function estimasiPermintaan()
    {
        $menu = Menu::with('kategori')
            ->orderBy('nama_menu')
            ->get();

        return view('owner.estimasi.index', compact('menu'));
    }

    // MENYIMPAN ESTIMASI DAN MENGHITUNG SPK
    public function simpanEstimasi(
        Request $request,
        $id,
        FuzzyTsukamotoService $fuzzy
    ) {
        $request->validate([
            'estimasi_permintaan' => 'required|numeric|min:0|max:200',
        ], [
            'estimasi_permintaan.required' => 'Estimasi permintaan wajib diisi.',
            'estimasi_permintaan.numeric' => 'Estimasi harus berupa angka.',
            'estimasi_permintaan.min' => 'Estimasi tidak boleh kurang dari 0.',
            'estimasi_permintaan.max' => 'Estimasi maksimal 200 porsi per hari.',
        ]);

        $menu = Menu::with('resep.bahanBaku')->findOrFail($id);

        // Simpan estimasi permintaan harian.
        $menu->update([
            'estimasi_permintaan' => $request->estimasi_permintaan,
        ]);

        // Menu tanpa resep belum bisa dihitung kapasitas produksinya.
        if ($menu->resep->isEmpty()) {
            return redirect()
                ->route('owner.estimasi.index')
                ->with(
                    'warning',
                    'Estimasi berhasil disimpan, tetapi SPK belum dihitung karena menu ini belum memiliki resep.'
                );
        }

        // Hitung kapasitas produksi aktual berdasarkan stok bahan.
        $kapasitasAktual = $fuzzy->hitungKapasitas($menu);

        // Jalankan perhitungan Fuzzy Tsukamoto.
        $hasil = $fuzzy->hitung(
            $kapasitasAktual,
            (float) $request->estimasi_permintaan
        );

        // Simpan atau perbarui hasil SPK.
        HasilSpk::updateOrCreate(
            [
                'id_menu' => $menu->id_menu,
            ],
            [
                'kapasitas_produksi' => $kapasitasAktual,
                'estimasi_permintaan' => $request->estimasi_permintaan,
                'indeks_ketersediaan' => $hasil['indeks_ketersediaan'],
                'status_ketersediaan' => $hasil['status_ketersediaan'],
                'waktu_perhitungan' => now(),
            ]
        );

        // Perbarui status ketersediaan pada data menu.
        $menu->update([
            'status_ketersediaan' => $hasil['status_ketersediaan'],
        ]);

        return redirect()
            ->route('owner.estimasi.index')
            ->with(
                'success',
                'Estimasi berhasil disimpan dan SPK berhasil dihitung.'
            );
    }

    // MENAMPILKAN DAFTAR BAHAN BAKU
    public function bahanBaku()
    {
        $bahanBaku = BahanBaku::orderBy('nama_bahan')->get();

        return view('owner.bahan-baku.index', compact('bahanBaku'));
    }

    // MENAMBAHKAN BAHAN BAKU
    public function storeBahanBaku(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:255|unique:bahan_baku,nama_bahan',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        BahanBaku::create([
            'nama_bahan' => $request->nama_bahan,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'stok_minimum' => $request->stok_minimum,
        ]);

        return redirect()
            ->route('owner.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    // FORM EDIT BAHAN BAKU
    public function editBahanBaku($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        return view('owner.bahan-baku.edit', compact('bahan'));
    }

    // MEMPERBARUI BAHAN BAKU
    public function updateBahanBaku(Request $request, $id)
    {
        $bahan = BahanBaku::findOrFail($id);

        $request->validate([
            'nama_bahan' => 'required|string|max:255|unique:bahan_baku,nama_bahan,' . $id . ',id_bahan',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        $bahan->update([
            'nama_bahan' => $request->nama_bahan,
            'satuan' => $request->satuan,
            'stok' => $request->stok,
            'stok_minimum' => $request->stok_minimum,
        ]);

        return redirect()
            ->route('owner.bahan-baku.index')
            ->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    // MENGHAPUS BAHAN BAKU
    public function hapusBahanBaku($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        if ($bahan->resep()->exists()) {
            return back()->withErrors([
                'bahan' => 'Bahan baku tidak dapat dihapus karena sudah digunakan dalam resep menu.'
            ]);
        }

        $bahan->delete();

        return redirect()
            ->route('owner.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }

    // MENAMPILKAN DAFTAR RESEP MENU
    public function resep()
    {
        $resep = Resep::with(['menu', 'bahanBaku'])
            ->latest()
            ->get();

        return view('owner.resep.index', compact('resep'));
    }

    // FORM TAMBAH RESEP
    public function createResep()
    {
        $menu = Menu::orderBy('nama_menu')->get();
        $bahanBaku = BahanBaku::orderBy('nama_bahan')->get();

        return view('owner.resep.create', compact(
            'menu',
            'bahanBaku'
        ));
    }

    // MENYIMPAN RESEP
    public function storeResep(Request $request)
    {
        $request->validate([
            'id_menu' => 'required|exists:menu,id_menu',
            'id_bahan' => [
                'required',
                'exists:bahan_baku,id_bahan',
                Rule::unique('resep', 'id_bahan')
                    ->where(fn ($query) => $query->where('id_menu', $request->id_menu)),
            ],
            'jumlah_bahan' => 'required|numeric|gt:0',
        ], [
            'id_bahan.unique' => 'Bahan baku tersebut sudah terdaftar dalam resep menu ini.',
        ]);

        Resep::create([
            'id_menu' => $request->id_menu,
            'id_bahan' => $request->id_bahan,
            'jumlah_bahan' => $request->jumlah_bahan,
        ]);

        return redirect()
            ->route('owner.resep.index')
            ->with('success', 'Resep menu berhasil ditambahkan.');
    }

    // FORM EDIT RESEP
    public function editResep($id)
    {
        $resep = Resep::findOrFail($id);

        $menu = Menu::orderBy('nama_menu')->get();
        $bahanBaku = BahanBaku::orderBy('nama_bahan')->get();

        return view('owner.resep.edit', compact(
            'resep',
            'menu',
            'bahanBaku'
        ));
    }

    // MEMPERBARUI RESEP
    public function updateResep(Request $request, $id)
    {
        $resep = Resep::findOrFail($id);

        $request->validate([
            'id_menu' => 'required|exists:menu,id_menu',
            'id_bahan' => [
                'required',
                'exists:bahan_baku,id_bahan',
                Rule::unique('resep', 'id_bahan')
                    ->where(fn ($query) => $query->where('id_menu', $request->id_menu))
                    ->ignore($id, 'id_resep'),
            ],
            'jumlah_bahan' => 'required|numeric|gt:0',
        ], [
            'id_bahan.unique' => 'Bahan baku tersebut sudah terdaftar dalam resep menu ini.',
        ]);

        $resep->update([
            'id_menu' => $request->id_menu,
            'id_bahan' => $request->id_bahan,
            'jumlah_bahan' => $request->jumlah_bahan,
        ]);

        return redirect()
            ->route('owner.resep.index')
            ->with('success', 'Resep menu berhasil diperbarui.');
    }

    // MENGHAPUS RESEP
    public function hapusResep($id)
    {
        $resep = Resep::findOrFail($id);

        $resep->delete();

        return redirect()
            ->route('owner.resep.index')
            ->with('success', 'Resep menu berhasil dihapus.');
    }
    // HALAMAN HASIL SPK
public function hasilSpk()
{
    $hasilSpk = HasilSpk::with('menu')
        ->latest()
        ->get();

    return view('owner.hasil-spk', compact('hasilSpk'));
}

// HALAMAN REKOMENDASI RESTOK
public function rekomendasiRestok()
{
    $bahanMenipis = BahanBaku::whereColumn(
        'stok',
        '<=',
        'stok_minimum'
    )
        ->orderBy('stok')
        ->get();

    return view('owner.rekomendasi-restok', compact('bahanMenipis'));
}

// HALAMAN INPUT STOK MASUK
public function inputStok()
{
    $bahanBaku = BahanBaku::orderBy('nama_bahan')->get();

    return view('owner.input-stok', compact('bahanBaku'));
}

// MENYIMPAN STOK MASUK
public function simpanStok(Request $request)
{
    $request->validate([
        'id_bahan' => 'required|exists:bahan_baku,id_bahan',
        'jumlah_masuk' => 'required|numeric|gt:0',
    ], [
        'id_bahan.required' => 'Pilih bahan baku terlebih dahulu.',
        'id_bahan.exists' => 'Bahan baku tidak ditemukan.',
        'jumlah_masuk.required' => 'Jumlah stok masuk wajib diisi.',
        'jumlah_masuk.numeric' => 'Jumlah stok harus berupa angka.',
        'jumlah_masuk.gt' => 'Jumlah stok harus lebih dari nol.',
    ]);

    $bahan = BahanBaku::findOrFail($request->id_bahan);

    // Menambahkan stok masuk ke stok yang sudah ada.
    $bahan->increment('stok', $request->jumlah_masuk);

    return redirect()
        ->route('owner.input-stok')
        ->with('success', 'Stok bahan baku berhasil ditambahkan.');
}
}
