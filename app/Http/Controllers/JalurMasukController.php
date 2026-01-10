<?php

namespace App\Http\Controllers;

use App\Models\JalurMasuk; // Pastiin Model-nya juga sudah dibuat
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class JalurMasukController extends Controller
{
    public function index()
    {
        $jalurs = JalurMasuk::all();
        return view('admin.jalur.index', compact('jalurs'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_jalur' => 'required|unique:jalur_masuks']);
        JalurMasuk::create($request->all());
        return back()->with('success', 'Jalur baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        JalurMasuk::findOrFail($id)->delete();
        return back()->with('success', 'Jalur berhasil dihapus!');
    }
}