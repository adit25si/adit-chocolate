<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisCokelat extends Model
{
    protected $table = 'jenis_cokelat';

    protected $fillable = [
        'nama_jenis',
        'deskripsi',
    ];

    public function varian(): HasMany
    {
        return $this->hasMany(
            VarianCokelat::class,
            'jenis_cokelat_id'
        );
    }
}
