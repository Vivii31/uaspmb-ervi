<?php

namespace App\Exports;

use App\Models\Pendaftar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PendaftarExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Ambil data pendaftar beserta relasi user dan jalurnya
        return Pendaftar::with(['user', 'jalur'])->get();
    }

    // Mengatur judul kolom di Excel
    public function headings(): array
    {
        return [
            'No. Pendaftaran',
            'Nama Lengkap',
            'NIK',
            'Asal Sekolah',
            'Jalur Masuk',
            'Nilai Rata-rata',
            'Status Verifikasi',
            'Tanggal Daftar',
        ];
    }

    // Memetakan data agar yang muncul adalah Nama, bukan ID
    public function map($pendaftar): array
    {
        return [
            $pendaftar->no_pendaftaran,
            $pendaftar->user->name,
            "'" . $pendaftar->nik, // Kasih tanda petik agar NIK tidak berubah jadi format scientific di Excel
            $pendaftar->asal_sekolah,
            $pendaftar->jalur->nama_jalur,
            $pendaftar->nilai_rata_un,
            $pendaftar->status_verifikasi,
            $pendaftar->created_at->format('d-m-Y'),
        ];
    }
}

