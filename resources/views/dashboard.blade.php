<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div class="space-y-8 fade-in">
        
        @role('admin')
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="md:col-span-4 mb-4">
                <h1 class="text-4xl font-black text-slate-800 tracking-tighter uppercase italic">Control <span class="text-indigo-600">Panel</span></h1>
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em]">Administrator Authority Mode</p>
            </div>

            <div class="bg-indigo-600 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-indigo-200 md:col-span-2 relative overflow-hidden group">
                <div class="absolute -right-10 -bottom-10 h-40 w-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-all duration-700"></div>
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60">Total Pelamar Masuk</p>
                <h3 class="text-7xl font-black mt-2 tracking-tighter">{{ $stats['total'] }}</h3>
                <div class="mt-8 flex gap-4 text-[9px] font-black uppercase">
                    <span class="bg-white/20 px-3 py-1 rounded-full text-white">Live Data</span>
                    <span class="text-indigo-200">2026 Academic Year</span>
                </div>
            </div>

            <div class="bg-emerald-500 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-emerald-100 relative overflow-hidden group">
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 text-emerald-100">Lulus</p>
                <h3 class="text-5xl font-black mt-2 tracking-tighter">{{ $stats['lulus'] }}</h3>
                <svg class="absolute right-6 bottom-6 h-12 w-12 text-white/20" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" /><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" /></svg>
            </div>

            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-slate-100 border border-slate-50 relative group">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Pending</p>
                <h3 class="text-5xl font-black mt-2 text-amber-500 tracking-tighter">{{ $stats['pending'] }}</h3>
                <div class="absolute right-8 top-8 h-2 w-2 bg-amber-500 rounded-full animate-ping"></div>
            </div>

            <div class="md:col-span-3 bg-white/70 backdrop-blur-xl rounded-[3rem] p-10 border border-white shadow-2xl shadow-slate-100">
                <h4 class="text-xs font-black text-slate-800 uppercase tracking-widest mb-10 flex items-center gap-2">
                    <span class="h-2 w-2 bg-indigo-600 rounded-full"></span> Sebaran Jalur
                </h4>
                <div class="h-64"><canvas id="adminChart"></canvas></div>
            </div>

            <div class="bg-slate-900 rounded-[3rem] p-8 text-white">
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] opacity-40 mb-6">Recent Entry</h4>
                <div class="space-y-6">
                    @foreach($recent as $r)
                    <div class="flex items-center gap-4">
                        <div class="h-10 w-10 bg-white/10 rounded-xl flex items-center justify-center font-black text-xs uppercase">{{ substr($r->user->name, 0, 1) }}</div>
                        <div class="overflow-hidden">
                            <p class="text-xs font-black truncate">{{ $r->user->name }}</p>
                            <p class="text-[9px] text-slate-500 uppercase font-bold">{{ $r->no_pendaftaran }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="max-w-5xl mx-auto space-y-10">

            @if(!$pendaftar)
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-[3rem] p-12 text-center text-white shadow-2xl relative overflow-hidden">
                    <h2 class="text-3xl font-black mb-4 uppercase tracking-widest italic">Kamu Belum Terdaftar, Mang!</h2>
                    <p class="text-slate-400 text-sm max-w-md mx-auto mb-10 leading-relaxed">Segera lengkapi datamu untuk memulai seleksi PMB 2026. Kursi terbatas!</p>
                    <a href="{{ route('pendaftar.create') }}" class="inline-block px-12 py-5 bg-indigo-600 hover:bg-white hover:text-indigo-600 rounded-2xl font-black uppercase tracking-[0.2em] text-xs transition-all duration-500 shadow-xl shadow-indigo-500/20">
                        MULAI DAFTAR SEKARANG
                    </a>
                </div>
            @else
                @if($pendaftar->status_verifikasi == 'Pending')
                    <div class="space-y-8">
                        <div class="bg-white/80 backdrop-blur-xl rounded-[3rem] p-10 shadow-2xl shadow-indigo-100 border border-white flex flex-col md:flex-row items-center gap-8 relative overflow-hidden">
                            <div class="h-24 w-24 bg-indigo-600 rounded-[2rem] flex items-center justify-center shadow-2xl shadow-indigo-200 shrink-0 rotate-3">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <div class="text-center md:text-left">
                                <h2 class="text-3xl font-black text-slate-800 tracking-tighter italic uppercase">Data Berhasil Dikirim!</h2>
                                <p class="text-slate-500 font-bold text-xs uppercase tracking-[0.2em] mt-2">Bismillah, langkah awal perjuanganmu sudah dimulai.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="md:col-span-2 bg-slate-900 rounded-[3rem] p-8 text-white relative overflow-hidden group">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-indigo-400 text-[10px] font-black uppercase tracking-[0.3em] mb-2">Registration ID</p>
                                        <h3 class="text-3xl font-black tracking-tighter italic">{{ $pendaftar->no_pendaftaran }}</h3>
                                    </div>
                                    <div class="bg-white/10 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest border border-white/10">
                                        {{ $pendaftar->jalur->nama_jalur }}
                                    </div>
                                </div>
                                <div class="mt-10 grid grid-cols-2 gap-6 border-t border-white/10 pt-8">
                                    <div>
                                        <p class="text-slate-500 text-[9px] font-black uppercase tracking-widest">Waktu Daftar</p>
                                        <p class="font-bold text-sm">{{ $pendaftar->created_at->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-slate-500 text-[9px] font-black uppercase tracking-widest">Asal Sekolah</p>
                                        <p class="font-bold text-sm truncate">{{ $pendaftar->asal_sekolah }}</p>
                                    </div>
                                </div>
                                <div class="mt-10">
                                    <a href="{{ route('pendaftar.download') }}" target="_blank" class="flex items-center justify-center gap-3 w-full py-4 bg-indigo-600 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-white hover:text-indigo-600 transition-all duration-500 shadow-xl">
                                        Download Kartu Registrasi
                                    </a>
                                </div>
                            </div>
                            <div class="bg-white rounded-[3rem] p-8 shadow-xl shadow-slate-100 border border-slate-50">
                                <h4 class="text-xs font-black text-slate-800 uppercase tracking-widest mb-8 flex items-center gap-2">
                                    <span class="h-2 w-2 bg-indigo-600 rounded-full animate-ping"></span> Apa Selanjutnya?
                                </h4>
                                <div class="relative space-y-8 before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-100 pl-8">
                                    <div class="relative"><div class="absolute -left-8 top-1 h-6 w-6 bg-indigo-600 rounded-lg flex items-center justify-center text-white"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg></div><p class="text-[10px] font-black text-slate-800 uppercase">Verifikasi Data</p></div>
                                    <div class="relative opacity-40"><div class="absolute -left-8 top-1 h-6 w-6 bg-slate-200 rounded-lg flex items-center justify-center text-slate-500 text-[10px] font-black">2</div><p class="text-[10px] font-black text-slate-800 uppercase">Seleksi Akademik</p></div>
                                    <div class="relative opacity-40"><div class="absolute -left-8 top-1 h-6 w-6 bg-slate-200 rounded-lg flex items-center justify-center text-slate-500 text-[10px] font-black">3</div><p class="text-[10px] font-black text-slate-800 uppercase">Hasil Final</p></div>
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($pendaftar->status_verifikasi == 'Lulus')
                    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
                    <script>
                        var duration = 5 * 1000;
                        var animationEnd = Date.now() + duration;
                        var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };
                        function randomInRange(min, max) { return Math.random() * (max - min) + min; }
                        var interval = setInterval(function() {
                            var timeLeft = animationEnd - Date.now();
                            if (timeLeft <= 0) return clearInterval(interval);
                            var particleCount = 50 * (timeLeft / duration);
                            confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
                            confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
                        }, 250);
                    </script>

                    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-[3rem] p-12 text-white shadow-2xl relative overflow-hidden group">
                        <div class="absolute -right-20 -top-20 h-64 w-64 bg-white/10 rounded-full blur-3xl group-hover:scale-125 transition-all duration-1000"></div>
                        <div class="relative z-10 flex flex-col md:flex-row items-center gap-10">
                            <div class="flex-1 space-y-4 text-center md:text-left">
                                <span class="inline-block px-4 py-1 bg-white/20 rounded-full text-[10px] font-black tracking-widest uppercase italic border border-white/20">Admission Final Result</span>
                                <h2 class="text-4xl font-black italic tracking-tighter uppercase leading-tight">Selamat!<br>Anda Lulus Seleksi.</h2>
                                <p class="text-indigo-700 text-sm font-bold bg-white px-6 py-3 rounded-2xl inline-block mt-2">🎉 Segera lakukan daftar ulang untuk mengamankan kursi Anda.</p>
                                <div class="flex flex-wrap justify-center md:justify-start gap-4 pt-8">
                                    <a href="{{ route('pendaftar.download_sk') }}" target="_blank" class="px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl hover:scale-105 transition-all">Download SK Kelulusan</a>
                                    <a href="#" class="px-8 py-4 bg-indigo-100 text-indigo-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-white transition-all">Grup WA MABA</a>
                                </div>
                            </div>
                            <div class="hidden md:flex h-48 w-48 bg-white/10 rounded-[3rem] items-center justify-center backdrop-blur-md rotate-3 border border-white/20 shadow-2xl">
                                <svg class="w-24 h-24 text-indigo-100" fill="currentColor" viewBox="0 0 20 20"><path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" /></svg>
                            </div>
                        </div>
                    </div>

                @else
                    <div class="bg-white rounded-[3rem] p-12 text-center border-2 border-slate-100 shadow-xl shadow-slate-50">
                        <h2 class="text-3xl font-black text-slate-800 uppercase italic tracking-tighter">Tetap Semangat, Mang!</h2>
                        <p class="text-slate-400 text-sm font-medium mt-4 max-w-lg mx-auto leading-relaxed">Mohon maaf, saat ini Antum belum bisa bergabung. Jangan menyerah, masih ada jalur lain menanti perjuangan Antum.</p>
                        <div class="mt-8">
                            <a href="#" class="px-10 py-4 bg-slate-100 text-slate-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all">Lihat Jalur Lain</a>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-10">
                    <div class="bg-white rounded-[2.5rem] p-10 shadow-xl shadow-slate-100 border border-slate-50">
                        <h3 class="text-xl font-black italic tracking-tighter text-slate-800 uppercase mb-2">Informasi Penting</h3>
                        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-6">Wajib dibaca peserta</p>
                        <ul class="space-y-4">
                            <li class="flex items-center gap-3 text-[10px] font-black text-slate-600 italic uppercase"><span class="h-2 w-2 bg-indigo-600 rounded-full"></span> Foto 3x4 Background Merah</li>
                            <li class="flex items-center gap-3 text-[10px] font-black text-slate-600 italic uppercase"><span class="h-2 w-2 bg-indigo-600 rounded-full"></span> Membawa kartu ujian asli</li>
                        </ul>
                    </div>
                </div>
            @endif
        </div>
        @endrole
    </div>

    @role('admin')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('adminChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData->pluck('nama_jalur')) !!},
                datasets: [{
                    label: 'Pendaftar',
                    data: {!! json_encode($chartData->pluck('total')) !!},
                    backgroundColor: ['#4f46e5', '#8b5cf6', '#ec4899'],
                    borderRadius: 15,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { display: false }, x: { grid: { display: false }, border: { display: false } } }
            }
        });
    </script>
    @endrole
</x-app-layout>