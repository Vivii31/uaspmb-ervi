<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    // Tambahkan baris ini biar Laravel gak nebak-nebak lagi
    protected $table = 'pendaftars'; 

    protected $fillable = [
         'user_id','jalur_id','no_pendaftaran','nik',
    'asal_sekolah','prodi',
    'foto','ijazah',
    'status_verifikasi',
    'nilai_rata_un',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Jalur
    public function jalur()
    {
        return $this->belongsTo(JalurMasuk::class, 'jalur_id');
    }

}