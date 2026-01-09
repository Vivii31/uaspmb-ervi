<x-app-layout>
    <div class="min-h-screen bg-[#f0f4f8] py-12 px-4 sm:px-6 lg:px-8 font-sans selection:bg-indigo-500 selection:text-white">
        <div class="max-w-4xl mx-auto">
            
            <div class="relative mb-12 text-center">
                <div class="absolute inset-0 -top-8 -z-10 flex justify-center opacity-30 blur-3xl">
                    <div class="h-32 w-64 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full animate-pulse"></div>
                </div>
                <h1 class="text-5xl font-black text-slate-900 tracking-tight italic uppercase italic">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">PMB</span> ONLINE
                </h1>
                <p class="mt-3 text-slate-500 font-medium tracking-widest uppercase text-xs">Penerimaan Mahasiswa Baru Tahun Akademik 2026/2027</p>
                <div class="mt-4 h-1 w-20 bg-indigo-600 mx-auto rounded-full"></div>
            </div>

            <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-[0_32px_64px_-15px_rgba(0,0,0,0.1)] border border-white p-8 md:p-12">
                <form action="{{ route('pendaftar.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        
                        <div class="space-y-6">
                            <h3 class="text-lg font-bold text-indigo-600 flex items-center gap-2 mb-6">
                                <span class="h-8 w-8 bg-indigo-100 rounded-lg flex items-center justify-center text-sm">01</span>
                                Identitas Pribadi
                            </h3>

                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block ml-1">Nomor Induk Kependudukan (NIK)</label>
                                <input type="text" name="nik" maxlength="16" class="w-full bg-slate-100/50 border-2 border-transparent focus:border-indigo-500 focus:bg-white focus:ring-0 rounded-2xl py-4 px-6 font-bold text-slate-700 transition-all placeholder:text-slate-300" placeholder="Masukkan 16 digit NIK">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block ml-1">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" class="w-full bg-slate-100/50 border-2 border-transparent focus:border-indigo-500 focus:bg-white focus:ring-0 rounded-2xl py-4 px-6 font-bold text-slate-700 transition-all" placeholder="Bandung">
                                </div>
                                <div>
                                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block ml-1">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="w-full bg-slate-100/50 border-2 border-transparent focus:border-indigo-500 focus:bg-white focus:ring-0 rounded-2xl py-4 px-6 font-bold text-slate-700 transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <h3 class="text-lg font-bold text-purple-600 flex items-center gap-2 mb-6">
                                <span class="h-8 w-8 bg-purple-100 rounded-lg flex items-center justify-center text-sm">02</span>
                                Data Akademik
                            </h3>

                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block ml-1">Asal Sekolah</label>
                                <input type="text" name="asal_sekolah" class="w-full bg-slate-100/50 border-2 border-transparent focus:border-purple-500 focus:bg-white focus:ring-0 rounded-2xl py-4 px-6 font-bold text-slate-700 transition-all placeholder:text-slate-300" placeholder="SMK/SMA/MA Asal">
                            </div>

                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block ml-1">Rata-rata Nilai UN/Rapor</label>
                                    <input type="number" step="0.01" name="nilai_rata_un" class="w-full bg-slate-100/50 border-2 border-transparent focus:border-purple-500 focus:bg-white focus:ring-0 rounded-2xl py-4 px-6 font-bold text-slate-700 transition-all" placeholder="Contoh: 85.50">
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-2 space-y-8 pt-6 border-t border-slate-100">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <div>
                                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-2 block ml-1 text-center md:text-left">Pilih Jalur Masuk</label>
                                    <div class="grid grid-cols-1 gap-3">
                                        @foreach($jalurs as $jalur)
                                        <label class="relative flex items-center p-4 bg-slate-50 rounded-2xl cursor-pointer hover:bg-indigo-50 transition-all border-2 border-transparent has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/50 group">
                                            <input type="radio" name="jalur_id" value="{{ $jalur->id }}" class="hidden peer" required>
                                            <div class="flex flex-col">
                                                <span class="font-black text-slate-700 group-hover:text-indigo-600">{{ $jalur->nama_jalur }}</span>
                                                <span class="text-[10px] text-slate-400 font-medium">{{ $jalur->keterangan }}</span>
                                            </div>
                                            <div class="absolute right-4 hidden peer-checked:block">
                                                <svg class="h-6 w-6 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                            </div>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="flex flex-col items-center justify-center p-8 bg-indigo-600 rounded-[2rem] text-white shadow-2xl shadow-indigo-200 relative overflow-hidden group">
                                    <div class="absolute -right-4 -top-4 h-24 w-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                                    <svg class="h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <span class="font-black uppercase tracking-widest text-xs mb-2">Upload Pas Foto</span>
                                    <input type="file" name="foto" class="text-xs font-bold block w-full text-indigo-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-white file:text-indigo-600 hover:file:bg-indigo-50 transition-all" required>
                                    <p class="mt-4 text-[9px] text-indigo-200 italic">Format: JPG, PNG, Max 2MB</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 flex items-center justify-center">
                        <button type="submit" class="group relative px-12 py-5 bg-slate-900 text-white rounded-2xl font-black uppercase tracking-[0.2em] text-sm hover:bg-black transition-all shadow-[0_20px_40px_-10px_rgba(0,0,0,0.3)] hover:-translate-y-1">
                            Kirim Pendaftaran
                            <div class="absolute inset-0 rounded-2xl bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </button>
                    </div>

                </form>
            </div>
            
            <p class="mt-8 text-center text-slate-400 text-xs font-medium uppercase tracking-[0.3em]">&copy; 2026 Academic Admission System</p>
        </div>
    </div>
</x-app-layout>