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
   public function index(Request $request)
{
    // Query utama (biar blade aman & cepat)
    $query = Pendaftar::with(['user', 'jalur'])->latest();

    // Search: nama / no pendaftaran / nik
    if ($request->filled('search')) {
        $s = $request->search;
        $query->where(function ($q) use ($s) {
            $q->where('no_pendaftaran', 'like', "%{$s}%")
              ->orWhere('nik', 'like', "%{$s}%")
              ->orWhereHas('user', function ($uq) use ($s) {
                  $uq->where('name', 'like', "%{$s}%");
              });
        });
    }

    // Filter status
    if ($request->filled('status')) {
        $query->where('status_verifikasi', $request->status);
    }

    // Filter prodi (opsional)
    if ($request->filled('prodi')) {
        $query->where('prodi', $request->prodi);
    }

    // Filter jalur (opsional)
    if ($request->filled('jalur_id')) {
        $query->where('jalur_id', $request->jalur_id);
    }

    // Kalau AJAX (optional buat DataTables)
    if ($request->ajax()) {
        return response()->json(['data' => $query->get()]);
    }

    $pendaftars = $query->paginate(10)->withQueryString();
    $jalurs = JalurMasuk::orderBy('nama_jalur')->get();

    return view('admin.pendaftar.index', compact('pendaftars', 'jalurs'));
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
    $request->validate([
        'nik' => 'required|digits:16',
        'asal_sekolah' => 'required|string|min:3',
        'jalur_id' => 'required|exists:jalur_masuks,id',
        'prodi' => 'required|string',

        'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'ijazah' => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
    ], [
        'nik.required' => 'NIK wajib diisi.',
        'nik.digits' => 'NIK harus 16 digit.',
        'asal_sekolah.required' => 'Asal sekolah wajib diisi.',
        'jalur_id.required' => 'Silakan pilih jalur seleksi.',
        'prodi.required' => 'Silakan pilih program studi.',
        'foto.required' => 'Silakan upload pas foto.',
        'ijazah.required' => 'Silakan upload ijazah/SKL.',
    ]);

    $tahun = date('Y');
    $last = Pendaftar::whereYear('created_at', $tahun)->latest()->first();

    $nomorBaru = $last
        ? "PMB-$tahun-" . str_pad(((int)substr($last->no_pendaftaran, -4) + 1), 4, "0", STR_PAD_LEFT)
        : "PMB-$tahun-0001";

    $fotoPath = $request->file('foto')->store('foto-pendaftar', 'public');
    $ijazahPath = $request->file('ijazah')->store('ijazah-pendaftar', 'public');

    Pendaftar::create([
        'user_id' => Auth::id(),
        'jalur_id' => $request->jalur_id,
        'no_pendaftaran' => $nomorBaru,
        'nik' => $request->nik,
        'asal_sekolah' => $request->asal_sekolah,
        'prodi' => $request->prodi,
        'foto' => $fotoPath,
        'ijazah' => $ijazahPath,
        'status_verifikasi' => 'Pending',
    ]);
    return redirect()->route('dashboard')->with('success', "Pendaftaran berhasil! Nomor: $nomorBaru");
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
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:Pending,Lulus,Tidak Lulus'
    ]);

    $pendaftar = Pendaftar::with('user')->findOrFail($id);
    $pendaftar->update(['status_verifikasi' => $request->status]);

    return back()->with('success', 'Status pendaftar ' . $pendaftar->user->name . ' berhasil diperbarui!');
}
public function show($id)
{
    $pendaftar = Pendaftar::with(['user', 'jalur'])->findOrFail($id);
    return view('admin.pendaftar.show', compact('pendaftar'));
}
} // Hapus kurung tutup yang kelebihan di sini