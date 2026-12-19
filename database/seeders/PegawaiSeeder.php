<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        // AKUN KASIR
        Pegawai::updateOrCreate(
            ['username' => 'kasir'],
            [
                'nama_pegawai' => 'Admin Kasir',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
                'no_telepon' => '081234567801',
                'status_aktif' => true,
            ]
        );

        // AKUN KITCHEN
        Pegawai::updateOrCreate(
            ['username' => 'kitchen'],
            [
                'nama_pegawai' => 'Admin Kitchen',
                'password' => Hash::make('kitchen123'),
                'role' => 'kitchen',
                'no_telepon' => '081234567802',
                'status_aktif' => true,
            ]
        );

        // AKUN OWNER
        Pegawai::updateOrCreate(
            ['username' => 'owner'],
            [
                'nama_pegawai' => 'Admin Owner',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
                'no_telepon' => '081234567803',
                'status_aktif' => true,
            ]
        );
    }
}
