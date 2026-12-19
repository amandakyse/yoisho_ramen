<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customer';

    protected $primaryKey = 'id_customer';

    protected $fillable = [
        'nama_customer',
        'no_hp',
    ];

    public function pesanan()
    {
        return $this->hasMany(
            Pesanan::class,
            'id_customer',
            'id_customer'
        );
    }
}
