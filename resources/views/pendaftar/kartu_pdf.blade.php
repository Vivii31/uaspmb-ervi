<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Ujian - {{ $pendaftar->no_pendaftaran }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #334155; margin: 0; padding: 0; }
        .card { width: 100%; border: 2px solid #4f46e5; border-radius: 20px; overflow: hidden; }
        .header { background-color: #4f46e5; color: white; padding: 20px; text-align: center; }
        .header h2 { margin: 0; letter-spacing: 2px; text-transform: uppercase; font-style: italic; }
        .header p { margin: 5px 0 0; font-size: 10px; opacity: 0.8; letter-spacing: 1px; }
        
        .content { padding: 30px; }
        
        /* Layout Utama pakai Tabel biar bisa ke samping */
        .main-table { width: 100%; border-collapse: collapse; }
        .photo-cell { width: 120px; vertical-align: top; }
        .data-cell { padding-left: 30px; vertical-align: top; }

        /* Style Foto */
        .photo-box { width: 120px; height: 150px; border: 3px solid #f1f5f9; border-radius: 10px; overflow: hidden; }
        .photo-box img { width: 100%; height: 100%; object-fit: cover; }

        /* Style Baris Data (Nama: Raihan) */
        .info-table { width: 100%; }
        .info-table td { padding: 8px 0; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
        .label { font-weight: bold; color: #64748b; width: 120px; text-transform: uppercase; font-size: 10px; }
        .value { font-weight: 900; color: #1e293b; text-transform: uppercase; }
        
        .footer { background-color: #f8fafc; padding: 15px; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #f1f5f9; }
        .qr-code { float: right; margin-top: -10px; }
    </style>
</head>
<body>

    <div class="card">
        <div class="header">
            <h2>KARTU PESERTA PMB 2026</h2>
            <p>SISTEM INFORMASI AKADEMIK TERPADU</p>
        </div>

        <div class="content">
            <table class="main-table">
                <tr>
                    <td class="photo-cell">
                        <div class="photo-box">
                            @if($pendaftar->foto)
                                {{-- PENTING: Gunakan public_path agar DomPDF bisa baca file di lokal --}}
                                <img src="{{ public_path('storage/' . $pendaftar->foto) }}">
                            @else
                                <div style="text-align:center; padding-top: 50px; color: #ccc;">NO PHOTO</div>
                            @endif
                        </div>
                    </td>

                    <td class="data-cell">
                        <table class="info-table">
                            <tr>
                                <td class="label">No. Daftar</td>
                                <td class="value" style="color: #4f46e5;">: {{ $pendaftar->no_pendaftaran }}</td>
                            </tr>
                            <tr>
                                <td class="label">Nama Lengkap</td>
                                <td class="value">: {{ $pendaftar->user->name }}</td>
                            </tr>
                            <tr>
                                <td class="label">NIK</td>
                                <td class="value">: {{ $pendaftar->nik }}</td>
                            </tr>
                            <tr>
                                <td class="label">Asal Sekolah</td>
                                <td class="value">: {{ $pendaftar->asal_sekolah }}</td>
                            </tr>
                            <tr>
                                <td class="label">Jalur Masuk</td>
                                <td class="value">: {{ $pendaftar->jalur->nama_jalur }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Harap dibawa saat pelaksanaan seleksi. Dicetak otomatis oleh sistem pada {{ date('d/m/Y H:i') }}
        </div>
    </div>

</body>
</html>