<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\JalurMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PendaftarController extends Controller
{
    /**
     * Tampilkan daftar pendaftar (Untuk Admin)
     */
    public function index()
    {
        $pendaftars = Pendaftar::with(['user', 'jalur'])->latest()->paginate(10);
        return view('admin.pendaftar.index', compact('pendaftars'));
    }

    /**
     * Form pendaftaran (Untuk Calon Mahasiswa)
     */
    public function create()
    {
        // Cek apakah user ini sudah pernah daftar atau belum
        $cekPendaftar = Pendaftar::where('user_id', Auth::id())->first();
        
        if ($cekPendaftar) {
            return redirect()->route('dashboard')->with('info', 'Anda sudah melakukan pendaftaran.');
        }

        $jalurs = JalurMasuk::all();
        return view('pendaftar.create', compact('jalurs'));
    }

    /**
     * Simpan data pendaftaran + Logika Nomor Otomatis
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|numeric|digits:16',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'asal_sekolah' => 'required|string',
            'nilai_rata_un' => 'required|numeric',
            'jalur_id' => 'required|exists:jalur_masuk,id',
            'foto' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // LOGIKA NOMOR PENDAFTARAN OTOMATIS (PMB-2026-0001)
        $tahun = date('Y');
        $lastPendaftar = Pendaftar::whereYear('created_at', $tahun)->latest()->first();
        
        if (!$lastPendaftar) {
            $nomorBaru = "PMB-$tahun-0001";
        } else {
            // Ambil 4 angka terakhir, tambah 1
            $urut = (int)substr($lastPendaftar->no_pendaftaran, -4) + 1;
            $nomorBaru = "PMB-$tahun-" . str_pad($urut, 4, "0", STR_PAD_LEFT);
        }

        // Handle Upload Foto
        $path = $request->file('foto')->store('public/foto-pendaftar');

        // Simpan ke Database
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

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil! Nomor Anda: ' . $nomorBaru);
    }

    /**
     * Verifikasi Pendaftar (Update Status oleh Admin)
     */
    public function verifikasi(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->update([
            'status_verifikasi' => $request->status // Lulus / Tidak Lulus
        ]);

        return back()->with('success', 'Status pendaftar berhasil diperbarui.');
    }
}