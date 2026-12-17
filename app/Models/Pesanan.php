<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'nomor_pesanan',
        'nomor_meja',
        'total_harga',
        'status_pesanan',
        'waktu_pesanan',
    ];

    protected $casts = [
        'waktu_pesanan' => 'datetime',
        'total_harga' => 'decimal:2',
    ];

    public function detailPesanan()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function pembayaran()
    {
        return $this->hasOne(
            Pembayaran::class,
            'id_pesanan',
            'id_pesanan'
        );
    }
}
