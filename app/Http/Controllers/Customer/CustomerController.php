<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\KategoriMenu;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $kategori = KategoriMenu::with('menu')->get();

        $menu = Menu::with('kategori')
            ->where('status_ketersediaan', 'tersedia');

        if ($request->filled('search')) {
            $menu->where(
                'nama_menu',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('kategori')) {
            $menu->where('id_kategori', $request->kategori);
        }

        $menu = $menu->orderBy('nama_menu')->get();

        return view('customer.menu', compact('kategori', 'menu'));
    }

    public function detail($id)
    {
        $menu = Menu::with('kategori')->findOrFail($id);

        return response()->json($menu);
    }

    public function keranjang()
    {
        $keranjang = session()->get('keranjang', []);

        return view('customer.keranjang', compact('keranjang'));
    }

    public function tambahKeranjang($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->status_ketersediaan !== 'tersedia') {
            return back()->with('error', 'Menu sedang tidak tersedia.');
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
        } elseif ($request->aksi === 'kurang') {
            if ($keranjang[$id]['jumlah'] > 1) {
                $keranjang[$id]['jumlah']--;
            }
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('customer.keranjang');
    }

    public function hapusKeranjang($id)
    {
        $keranjang = session()->get('keranjang', []);

        unset($keranjang[$id]);

        session()->put('keranjang', $keranjang);

        return redirect()
            ->route('customer.keranjang')
            ->with('success', 'Menu berhasil dihapus dari keranjang.');
    }
}
