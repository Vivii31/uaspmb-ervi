<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->hasRole('admin')) {
            // DATA BUAT ADMIN
            $stats = [
                'total'        => Pendaftar::count(),
                'lulus'        => Pendaftar::where('status_verifikasi', 'Lulus')->count(),
                'pending'      => Pendaftar::where('status_verifikasi', 'Pending')->count(),
                'tidak_lulus'  => Pendaftar::where('status_verifikasi', 'Tidak Lulus')->count(),
            ];

            $chartData = DB::table('pendaftars')
                ->join('jalur_masuks', 'pendaftars.jalur_id', '=', 'jalur_masuks.id')
                ->select('jalur_masuks.nama_jalur', DB::raw('count(*) as total'))
                ->groupBy('jalur_masuks.nama_jalur')
                ->get();

            $recent = Pendaftar::with('user')
    ->where('status_verifikasi', 'Pending')
    ->latest()
    ->take(5)
    ->get();

            return view('dashboard', compact('stats', 'chartData', 'recent'));
        }

        // DATA BUAT PESERTA (UPGRADE)
        $pendaftar = Pendaftar::with('jalur')
            ->where('user_id', $user->id)
            ->latest()        // ✅ ambil yang TERBARU
            ->first();

        // optional: biar blade lebih enak baca
        $status = $pendaftar?->status_verifikasi ?? 'Belum Daftar';

        return view('dashboard', compact('pendaftar', 'status'));
    }
}
