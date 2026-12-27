<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisTransaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama_jenis',
        'nominal_default',
    ];

    protected function casts(): array
    {
        return [
            'nominal_default' => 'decimal:2',
        ];
    }
}
