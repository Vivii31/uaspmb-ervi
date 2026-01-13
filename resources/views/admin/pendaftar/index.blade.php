<x-app-layout>
<div class="space-y-8">

    {{-- HEADER --}}
    <div>
        <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter">
            Data <span class="text-emerald-600">Siswa</span>
        </h1>
        <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">
            Manajemen Pendaftar PMB
        </p>
    </div>

    {{-- FILTER BAR --}}
    <form method="GET"
          class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-white/80 backdrop-blur-xl
                 p-6 rounded-[2rem] border border-emerald-100
                 shadow-[0_30px_90px_-70px_rgba(16,185,129,0.35)]">

        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama / no pendaftaran"
               class="md:col-span-2 rounded-xl border border-slate-200 px-4 py-3
                      text-sm focus:ring-emerald-500 focus:border-emerald-500">

        <select name="status"
                class="rounded-xl border border-slate-200 px-4 py-3 text-sm">
            <option value="">Semua Status</option>
            <option value="Pending" {{ request('status')=='Pending'?'selected':'' }}>Pending</option>
            <option value="Lulus" {{ request('status')=='Lulus'?'selected':'' }}>Lulus</option>
            <option value="Tidak Lulus" {{ request('status')=='Tidak Lulus'?'selected':'' }}>Tidak Lulus</option>
        </select>

        <button
            class="rounded-xl bg-emerald-600 text-white font-black uppercase text-xs
                   tracking-widest hover:bg-emerald-700 transition">
            Filter
        </button>
    </form>

    {{-- TABLE --}}
    <div class="overflow-hidden rounded-[2rem] border border-emerald-100 bg-white
                shadow-[0_30px_90px_-70px_rgba(16,185,129,0.35)]">

        <table class="w-full text-sm">
            <thead class="bg-emerald-50 text-emerald-700 uppercase text-[10px] tracking-widest">
                <tr>
                    <th class="px-6 py-4 text-left">Nama</th>
                    <th>No Pendaftaran</th>
                    <th>Jalur</th>
                    <th>Prodi</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($pendaftars as $p)
                <tr class="hover:bg-emerald-50/40 cursor-pointer"
                    onclick="window.location='{{ route('admin.pendaftar.show',$p->id) }}'">

                    <td class="px-6 py-4 font-bold text-slate-900">
                        {{ $p->user->name }}
                    </td>
                    <td>{{ $p->no_pendaftaran }}</td>
                    <td>{{ $p->jalur->nama_jalur }}</td>
                    <td>{{ $p->prodi }}</td>
                    <td>
                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase
                        {{ $p->status_verifikasi == 'Lulus' ? 'bg-emerald-100 text-emerald-700' :
                           ($p->status_verifikasi == 'Pending' ? 'bg-amber-100 text-amber-700' :
                           'bg-rose-100 text-rose-700') }}">
                            {{ $p->status_verifikasi }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-slate-500 font-bold uppercase text-xs">
                        Belum ada data pendaftar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</x-app-layout>
