<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilSpk extends Model
{
    protected $table = 'hasil_spk';

    protected $primaryKey = 'id_hasil_spk';

    protected $fillable = [
        'id_menu',
        'kapasitas_produksi',
        'estimasi_permintaan',
        'indeks_ketersediaan',
        'status_ketersediaan',
        'waktu_perhitungan',
    ];

    protected $casts = [
        'kapasitas_produksi' => 'decimal:2',
        'estimasi_permintaan' => 'decimal:2',
        'indeks_ketersediaan' => 'decimal:2',
        'waktu_perhitungan' => 'datetime',
    ];

    public function menu()
    {
        return $this->belongsTo(
            Menu::class,
            'id_menu',
            'id_menu'
        );
    }
}
