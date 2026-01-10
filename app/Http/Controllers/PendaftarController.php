<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pendaftar;
use App\Models\JalurMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Exports\PendaftarExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;


class PendaftarController extends Controller
{
    public function index()
    {
        if (request()->ajax()){
        $data = Pendaftar::with(['user', 'jalur'])->latest()->get();
        return response()->json([
            'data' => $data
        ]);
    }
    
    return view('admin.pendaftar.index');
    }

    public function create()
    {
        $cekPendaftar = Pendaftar::where('user_id', Auth::id())->first();
        if ($cekPendaftar) {
            return redirect()->route('dashboard')->with('info', 'Anda sudah melakukan pendaftaran.');
        }

        $jalurs = JalurMasuk::all();
        return view('pendaftar.create', compact('jalurs'));
    }

    public function store(Request $request)
    {
      {
    $request->validate([
        'nik' => 'required|numeric|digits:16',
        'tempat_lahir' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'asal_sekolah' => 'required|string',
        'nilai_rata_un' => 'required|numeric|max:100',
        
        // FIX: Ubah jalur_masuk menjadi jalur_masuks (tambah s)
        'jalur_id' => 'required|exists:jalur_masuks,id', 
        
        'foto' => 'required|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    // ... sisa kode logic nomor otomatis tetap sama ...
    $tahun = date('Y');
    $lastPendaftar = Pendaftar::whereYear('created_at', $tahun)->latest()->first();
    
    if (!$lastPendaftar) {
        $nomorBaru = "PMB-$tahun-0001";
    } else {
        $urut = (int)substr($lastPendaftar->no_pendaftaran, -4) + 1;
        $nomorBaru = "PMB-$tahun-" . str_pad($urut, 4, "0", STR_PAD_LEFT);
    }

    // Simpan foto
    $path = $request->file('foto')->store('foto-pendaftar', 'public');

    Pendaftar::create([
        'user_id' => Auth::id(),
        'no_pendaftaran' => $nomorBaru,
        'nik' => $request->nik,
        'tempat_lahir' => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'asal_sekolah' => $request->asal_sekolah,
        'nilai_rata_un' => $request->nilai_rata_un,
        'jalur_id' => $request->jalur_id,
        'foto' => $path,
        'status_verifikasi' => 'Pending',
    ]);
      }
    // Berikan notifikasi sukses yang cantik
    return redirect()->route('dashboard')->with('success', 'Selamat Mang! Pendaftaran berhasil. Nomor: ' . $nomorBaru);
    }

    public function verifikasi(Request $request, $id)
    {
       $pendaftar = Pendaftar::findOrFail($id);
    $pendaftar->update([
        'status_verifikasi' => $request->status
    ]);

    return back()->with('success', 'Status pendaftar ' . $pendaftar->user->name . ' berhasil diperbarui!');
    }

    public function cetakKartu($id)
    {
        $pendaftar = Pendaftar::with(['user', 'jalur'])->findOrFail($id);
        $pdf = Pdf::loadView('pendaftar.kartu_pdf', compact('pendaftar'))->setPaper('a5', 'landscape');
        return $pdf->stream('Kartu-Ujian-' . $pendaftar->no_pendaftaran . '.pdf');
    }

    public function downloadKartu()
    {
        $pendaftar = Pendaftar::where('user_id', Auth::id())->first();
        if (!$pendaftar) {
            return redirect()->route('dashboard')->with('info', 'Mang, daftar dulu baru bisa cetak kartu!');
        }
        $pdf = Pdf::loadView('pendaftar.kartu_pdf', compact('pendaftar'))->setPaper('a5', 'landscape');
        return $pdf->stream('Kartu-Ujian-' . $pendaftar->no_pendaftaran . '.pdf');
    }

    public function cetakSK()
    {
        $pendaftar = Pendaftar::with(['user', 'jalur'])->where('user_id', Auth::id())->first();
        if (!$pendaftar || $pendaftar->status_verifikasi != 'Lulus') {
            return redirect()->route('dashboard')->with('info', 'SK Kelulusan belum tersedia, Mang!');
        }
        $pdf = Pdf::loadView('pendaftar.sk_pdf', compact('pendaftar'))->setPaper('a4', 'portrait');
        return $pdf->stream('SK-Kelulusan-' . $pendaftar->no_pendaftaran . '.pdf');
    }

    public function exportExcel()
{
    return Excel::download(new PendaftarExport, 'Laporan-Pendaftar-PMB.xlsx');
}
} // Hapus kurung tutup yang kelebihan di sini