<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $pegawai = Pegawai::where('username', $request->username)
            ->where('status_aktif', true)
            ->first();

        if (!$pegawai || !Hash::check($request->password, $pegawai->password)) {
            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->onlyInput('username');
        }

        session([
            'pegawai_id' => $pegawai->id_pegawai,
            'pegawai_nama' => $pegawai->nama_pegawai,
            'pegawai_role' => $pegawai->role,
        ]);

        $request->session()->regenerate();

        return match ($pegawai->role) {
            'kasir' => redirect()->route('kasir.dashboard'),
            'kitchen' => redirect()->route('kitchen.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            default => redirect()->route('login'),
        };
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
