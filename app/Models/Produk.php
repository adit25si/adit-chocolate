<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    /** Stok sama dengan atau di bawah angka ini dianggap menipis. */
    public const BATAS_STOK_MENIPIS = 10;

    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'harga',
        'stok',
        'deskripsi',
    ];
}
