<x-app-layout>
    <div class="p-8 max-w-6xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter italic uppercase">Master Jalur Seleksi</h1>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Konfigurasi Jalur Penerimaan Mahasiswa</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white h-fit">
                <h3 class="text-sm font-black text-slate-800 uppercase mb-6 italic">Tambah Jalur Baru</h3>
                <form action="{{ route('admin.jalur.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2">Nama Jalur</label>
                        <input type="text" name="nama_jalur" placeholder="Misal: Jalur Prestasi" required
                            class="w-full mt-1 px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-sm">
                    </div>
                    <button type="submit" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-900 transition-all shadow-xl">
                        Simpan Jalur
                    </button>
                </form>
            </div>

            <div class="md:col-span-2 bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white">
                            <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest">Nama Jalur</th>
                            <th class="px-8 py-5 text-[10px] font-black uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($jalurs as $j)
                        <tr class="hover:bg-slate-50">
                            <td class="px-8 py-5 font-bold text-slate-700 uppercase text-sm italic">{{ $j->nama_jalur }}</td>
                            <td class="px-8 py-5 flex justify-center">
                                <form action="{{ route('admin.jalur.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Hapus jalur ini?')">
                                    @csrf @method('DELETE')
                                    <button class="h-10 w-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>