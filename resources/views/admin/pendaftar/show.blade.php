<x-app-layout>
<div class="space-y-8">

    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter">
                Detail <span class="text-emerald-600">Siswa</span>
            </h1>
            <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">
                No Pendaftaran: {{ $pendaftar->no_pendaftaran }}
            </p>
        </div>

        <a href="{{ route('admin.pendaftar.index') }}"
           class="px-6 py-3 rounded-2xl bg-white border border-emerald-100 text-emerald-700
                  font-black uppercase text-[10px] tracking-widest hover:bg-emerald-600 hover:text-white transition">
            Kembali
        </a>
    </div>

    {{-- CARD INFO --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-[2.5rem] bg-white/80 backdrop-blur-xl border border-emerald-100 p-8
                    shadow-[0_30px_90px_-70px_rgba(16,185,129,0.35)]">
            <h3 class="text-[10px] font-black uppercase tracking-[0.35em] text-emerald-700 mb-6">
                Identitas Pendaftar
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Nama</p>
                    <p class="font-extrabold text-slate-900">{{ $pendaftar->user->name }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">NIK</p>
                    <p class="font-extrabold text-slate-900">{{ $pendaftar->nik }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Asal Sekolah</p>
                    <p class="font-extrabold text-slate-900">{{ $pendaftar->asal_sekolah }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Prodi</p>
                    <p class="font-extrabold text-slate-900">{{ $pendaftar->prodi ?? '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Jalur</p>
                    <p class="font-extrabold text-slate-900">{{ $pendaftar->jalur->nama_jalur ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- STATUS + ACTION --}}
        <div class="rounded-[2.5rem] bg-white/80 backdrop-blur-xl border border-emerald-100 p-8
                    shadow-[0_30px_90px_-70px_rgba(16,185,129,0.35)]">
            <h3 class="text-[10px] font-black uppercase tracking-[0.35em] text-emerald-700 mb-6">
                Status Verifikasi
            </h3>

            <div class="mb-6">
                <span class="px-4 py-2 rounded-full text-[9px] font-black uppercase tracking-widest
                    {{ $pendaftar->status_verifikasi == 'Lulus' ? 'bg-emerald-100 text-emerald-700' :
                       ($pendaftar->status_verifikasi == 'Pending' ? 'bg-amber-100 text-amber-700' :
                       'bg-rose-100 text-rose-700') }}">
                    {{ $pendaftar->status_verifikasi }}
                </span>
            </div>

            <form method="POST" action="{{ route('admin.pendaftar.status', $pendaftar->id) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <select name="status" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm">
                    <option value="Pending" {{ $pendaftar->status_verifikasi == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Lulus" {{ $pendaftar->status_verifikasi == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                    <option value="Tidak Lulus" {{ $pendaftar->status_verifikasi == 'Tidak Lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                </select>

                <button class="w-full px-6 py-4 rounded-2xl bg-emerald-600 text-white font-black uppercase text-[10px]
                               tracking-widest hover:bg-emerald-700 transition shadow-lg shadow-emerald-600/20">
                    Simpan Status
                </button>
            </form>
        </div>
    </div>

    {{-- BERKAS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-[2.5rem] bg-white/80 backdrop-blur-xl border border-emerald-100 p-8
                    shadow-[0_30px_90px_-70px_rgba(16,185,129,0.35)]">
            <h3 class="text-[10px] font-black uppercase tracking-[0.35em] text-emerald-700 mb-6">Pas Foto</h3>

            @if($pendaftar->foto)
                <img src="{{ asset('storage/'.$pendaftar->foto) }}" class="w-full rounded-2xl border border-emerald-100" alt="Foto Pendaftar">
            @else
                <p class="text-slate-500 text-sm">Belum ada foto.</p>
            @endif
        </div>

        <div class="rounded-[2.5rem] bg-white/80 backdrop-blur-xl border border-emerald-100 p-8
                    shadow-[0_30px_90px_-70px_rgba(16,185,129,0.35)]">
            <h3 class="text-[10px] font-black uppercase tracking-[0.35em] text-emerald-700 mb-6">Ijazah / SKL</h3>

            @if($pendaftar->ijazah)
                <a href="{{ asset('storage/'.$pendaftar->ijazah) }}" target="_blank"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-slate-900 text-white font-black uppercase
                          text-[10px] tracking-widest hover:bg-emerald-600 transition">
                    Lihat Dokumen
                </a>
                <p class="mt-4 text-[10px] font-bold uppercase tracking-widest text-slate-500">
                    File: {{ basename($pendaftar->ijazah) }}
                </p>
            @else
                <p class="text-slate-500 text-sm">Belum ada dokumen.</p>
            @endif
        </div>
    </div>

</div>
</x-app-layout>
