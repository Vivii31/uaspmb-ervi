<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    use HasFactory;

    // WAJIB: Karena nama tabel di database singular (pendaftar)
    protected $table = 'pendaftar';

    protected $fillable = [
        'user_id',
        'no_pendaftaran',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'asal_sekolah',
        'nilai_rata_un',
        'jalur_id',
        'status_verifikasi',
        'foto'
    ];

    // Relasi ke akun User (Satu pendaftar punya satu akun login)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Jalur Masuk (Satu pendaftar memilih satu jalur)
    public function jalur()
    {
        return $this->belongsTo(JalurMasuk::class, 'jalur_id');
    }
}