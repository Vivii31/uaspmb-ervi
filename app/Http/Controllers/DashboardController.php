<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\User; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user(); // Pakai Auth facade lebih aman

        // Cek apakah user ada (biar gak error pas akses property)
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

            $recent = Pendaftar::with('user')->latest()->take(5)->get();

            return view('dashboard', compact('stats', 'chartData', 'recent'));
        } else {
            // DATA BUAT PESERTA
            $pendaftar = Pendaftar::where('user_id', $user->id)->first();
            
            return view('dashboard', compact('pendaftar'));
        }
    }
}