<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VarianCokelat extends Model
{
    protected $table = 'varian_cokelat';

    protected $fillable = [
        'jenis_cokelat_id',
        'nama_varian',
        'harga',
        'stok',
    ];

    public function jenisCokelat(): BelongsTo
    {
        return $this->belongsTo(
            JenisCokelat::class,
            'jenis_cokelat_id'
        );
    }
}
