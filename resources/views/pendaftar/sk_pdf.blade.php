<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SK Kelulusan - {{ $pendaftar->user->name }}</title>
    <style>
        /* Setup Halaman */
        @page { margin: 0; }
        body { font-family: 'Helvetica', sans-serif; margin: 0; padding: 0; color: #1e293b; line-height: 1.5; }
        
        /* Border Mewah */
        .border-outer { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 25px solid #4f46e5; box-sizing: border-box; }
        .border-inner { position: absolute; top: 35px; left: 35px; right: 35px; bottom: 35px; border: 2px solid #818cf8; }
        
        .container { padding: 100px 80px; position: relative; z-index: 10; }
        
        /* Header SK */
        .header { text-align: center; margin-bottom: 50px; }
        .header h1 { font-size: 38px; margin: 0; color: #4f46e5; letter-spacing: -1px; text-transform: uppercase; font-weight: 900; font-style: italic; }
        .header p { font-size: 11px; letter-spacing: 5px; font-weight: bold; color: #94a3b8; margin-top: 5px; text-transform: uppercase; }
        .line { width: 80px; height: 4px; background-color: #4f46e5; margin: 25px auto; }

        /* Isi Surat */
        .content-text { text-align: center; font-size: 15px; margin-bottom: 30px; }
        
        /* Tabel Data (Agar Nama : Raihan sejajar ke samping) */
        .data-table { width: 80%; margin: 0 auto 40px auto; border-collapse: collapse; }
        .data-table td { padding: 10px 5px; font-size: 16px; vertical-align: top; }
        .label { width: 180px; font-weight: bold; color: #64748b; text-transform: uppercase; font-size: 12px; }
        .separator { width: 20px; font-weight: bold; }
        .value { font-weight: 900; color: #0f172a; text-transform: uppercase; }

        /* Box Status Lulus */
        .status-box { text-align: center; margin: 30px 0; }
        .status-badge { background-color: #f0fdf4; border: 2px dashed #22c55e; color: #15803d; padding: 15px 40px; border-radius: 12px; display: inline-block; font-size: 22px; font-weight: 900; letter-spacing: 1px; }

        /* Tanda Tangan */
        .footer-table { width: 100%; margin-top: 60px; }
        .qr-placeholder { width: 100px; height: 100px; background-color: #f1f5f9; border-radius: 10px; }
        .signature-text { text-align: right; font-size: 14px; }

        /* Watermark */
        .watermark { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-45deg); font-size: 110px; font-weight: 900; color: rgba(79, 70, 229, 0.04); z-index: -1; }
    </style>
</head>
<body>
    <div class="border-outer"></div>
    <div class="border-inner"></div>
    <div class="watermark">OFFICIAL SUCCESS</div>
    
    <div class="container">
        <div class="header">
            <h1>CERTIFICATE</h1>
            <p>OF ADMISSION SELECTION</p>
            <div class="line"></div>
        </div>

        <div class="content-text">
            Panitia Penerimaan Mahasiswa Baru (PMB) PRO 2026 berdasarkan hasil seleksi akademik dan verifikasi berkas, dengan ini menyatakan bahwa:
        </div>

        <table class="data-table">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td class="separator">:</td>
                <td class="value">{{ $pendaftar->user->name }}</td>
            </tr>
            <tr>
                <td class="label">No. Pendaftaran</td>
                <td class="separator">:</td>
                <td class="value" style="color: #4f46e5;">{{ $pendaftar->no_pendaftaran }}</td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td class="separator">:</td>
                <td class="value">{{ $pendaftar->nik }}</td>
            </tr>
            <tr>
                <td class="label">Jalur Seleksi</td>
                <td class="separator">:</td>
                <td class="value">{{ $pendaftar->jalur->nama_jalur }}</td>
            </tr>
            <tr>
                <td class="label">Asal Sekolah</td>
                <td class="separator">:</td>
                <td class="value">{{ $pendaftar->asal_sekolah }}</td>
            </tr>
        </table>

        <div class="status-box">
            <div class="status-badge">DINYATAKAN: LULUS SELEKSI</div>
        </div>

        <div style="text-align: center; font-size: 14px; margin-top: 20px;">
            Selamat bergabung menjadi bagian dari civitas akademika PMB PRO 2026.<br>
            Silakan lakukan daftar ulang sebelum tanggal <strong>20 Januari 2026</strong>.
        </div>

        <table class="footer-table">
            <tr>
                <td width="60%">
                    <div style="font-size: 10px; color: #94a3b8; margin-top: 40px;">
                        * Dokumen ini diterbitkan secara elektronik oleh sistem.<br>
                        * Keabsahan dokumen dapat dicek melalui sistem informasi PMB PRO.
                    </div>
                </td>
                <td class="signature-text">
                    <p style="margin-bottom: 60px;">Bandung, {{ date('d F Y') }}<br>Panitia Seleksi PMB,</p>
                    <p><strong>( SISTEM VERIFIKASI OTOMATIS )</strong></p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>