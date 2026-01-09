<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JalurMasuk extends Model
{
    use HasFactory;

    // WAJIB: Karena nama tabel di database singular (jalur_masuk)
    protected $table = 'jalur_masuk';

    protected $fillable = [
        'nama_jalur',
        'keterangan'
    ];

    // Relasi ke Pendaftar (Satu jalur punya banyak pendaftar)
    public function pendaftars()
    {
        return $this->hasMany(Pendaftar::class, 'jalur_id');
    }
}