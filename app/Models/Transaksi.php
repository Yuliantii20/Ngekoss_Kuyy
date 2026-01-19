<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'pavorite';

    protected $fillable = [
        'kode_kamar',
        'nomer_kamar',
        'penghuni',
        'status'
    ];
}
