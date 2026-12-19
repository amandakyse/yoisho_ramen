<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'id_kategori',
        'nama_menu',
        'deskripsi',
        'harga',
        'gambar',
        'status_ketersediaan',
        'estimasi_permintaan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'estimasi_permintaan' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(
            KategoriMenu::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function resep()
    {
        return $this->hasMany(
            Resep::class,
            'id_menu',
            'id_menu'
        );
    }

    public function detailPesanan()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_menu',
            'id_menu'
        );
    }

    public function hasilSpk()
    {
        return $this->hasMany(
            HasilSpk::class,
            'id_menu',
            'id_menu'
        );
    }
}
