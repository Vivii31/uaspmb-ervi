<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/@lucide/lucide"></script>

    <div class="space-y-8 fade-in pb-10">
        
        {{-- ========================================== --}}
        {{-- SECTION: ADMINISTRATOR MODE                --}}
        {{-- ========================================== --}}
        @role('admin')
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="md:col-span-4 mb-4">
               <h1 class="text-4xl font-black text-slate-900 tracking-tighter uppercase italic">Control <span class="text-emerald-500">Panel</span></h1>
                <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.3em]">Administrator Authority Mode • School System</p>
            </div>
            <div class="md:col-span-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('admin.pendaftar.index') }}"
       class="group rounded-[2rem] bg-white border border-emerald-100 p-6 shadow-[0_25px_70px_-55px_rgba(16,185,129,0.35)] hover:bg-emerald-600 hover:text-white transition-all">
        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-600 group-hover:text-white/80">Pendaftar</p>
        <h3 class="mt-2 text-xl font-black tracking-tighter">Kelola Data</h3>
        <p class="mt-2 text-[10px] font-bold uppercase tracking-widest opacity-70">Filter • Validasi • Update</p>
    </a>

    <a href="{{ route('admin.pendaftar.index', ['status' => 'Pending']) }}"
       class="group rounded-[2rem] bg-white border border-emerald-100 p-6 shadow-[0_25px_70px_-55px_rgba(16,185,129,0.35)] hover:bg-amber-500 hover:text-white transition-all">
        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-amber-600 group-hover:text-white/80">Pending</p>
        <h3 class="mt-2 text-xl font-black tracking-tighter">Validasi Berkas</h3>
        <p class="mt-2 text-[10px] font-bold uppercase tracking-widest opacity-70">Butuh tindakan admin</p>
    </a>

    <a href="{{ route('admin.jalur.index') }}"
       class="group rounded-[2rem] bg-white border border-emerald-100 p-6 shadow-[0_25px_70px_-55px_rgba(16,185,129,0.35)] hover:bg-emerald-700 hover:text-white transition-all">
        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-600 group-hover:text-white/80">Jalur Masuk</p>
        <h3 class="mt-2 text-xl font-black tracking-tighter">Kelola Jalur</h3>
        <p class="mt-2 text-[10px] font-bold uppercase tracking-widest opacity-70">Tambah • Edit • Atur</p>
    </a>

    <a href="{{ route('admin.pendaftar.export') }}"
       class="group rounded-[2rem] bg-white border border-emerald-100 p-6 shadow-[0_25px_70px_-55px_rgba(16,185,129,0.35)] hover:bg-slate-900 hover:text-white transition-all">
        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-700 group-hover:text-white/80">Laporan</p>
        <h3 class="mt-2 text-xl font-black tracking-tighter">Export Data</h3>
        <p class="mt-2 text-[10px] font-bold uppercase tracking-widest opacity-70">Excel / CSV</p>
    </a>
</div>


            <div class="md:col-span-2 relative overflow-hidden rounded-[2.75rem] p-8
            bg-gradient-to-br from-emerald-600 via-emerald-600 to-teal-700
            text-white shadow-[0_40px_120px_-80px_rgba(16,185,129,0.9)] group">

    {{-- glow blobs --}}
    <div class="absolute -top-16 -left-16 h-56 w-56 bg-white/10 blur-[80px] rounded-full"></div>
    <div class="absolute -bottom-16 -right-16 h-56 w-56 bg-teal-300/20 blur-[90px] rounded-full"></div>

    {{-- icon watermark --}}
    <svg class="absolute right-6 top-6 w-20 h-20 text-white/10 rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>

    <p class="text-[10px] font-black uppercase tracking-[0.35em] opacity-80">
        Total Pendaftar Masuk
    </p>

    <div class="mt-4 flex items-end gap-3">
        <h3 class="text-7xl font-black tracking-tighter leading-none">
            {{ $stats['total'] }}
        </h3>
        <span class="mb-2 text-[10px] font-black uppercase tracking-widest opacity-80">
            Orang
        </span>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <span class="px-4 py-2 rounded-full bg-white/15 border border-white/20 text-[9px] font-black uppercase tracking-[0.25em]">
            Live Database
        </span>
        <span class="px-4 py-2 rounded-full bg-black/10 border border-white/10 text-[9px] font-black uppercase tracking-[0.25em] text-emerald-50">
            TA 2026/2027
        </span>
    </div>

    <div class="mt-8 h-[1px] w-full bg-white/15"></div>

    <p class="mt-4 text-[10px] font-bold uppercase tracking-widest text-emerald-100/90">
        Monitoring pendaftaran secara realtime.
    </p>

    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
        <div class="absolute -right-10 -bottom-10 h-40 w-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-all duration-700"></div>
    </div>
</div>

{{-- LULUS --}}
<div class="relative overflow-hidden rounded-[2.75rem] p-8
            bg-white/80 backdrop-blur-xl border border-emerald-100
            shadow-[0_30px_90px_-70px_rgba(16,185,129,0.35)] group">

    <div class="absolute -top-16 -right-16 h-44 w-44 bg-emerald-500/10 blur-[70px] rounded-full"></div>

    <p class="text-[10px] font-black uppercase tracking-[0.35em] text-emerald-700">
        Lulus Seleksi
    </p>

    <div class="mt-4 flex items-end justify-between">
        <h3 class="text-5xl font-black tracking-tighter text-slate-900 leading-none">
            {{ $stats['lulus'] }}
        </h3>

        <div class="h-12 w-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shadow-lg shadow-emerald-600/25 group-hover:scale-105 transition-transform">
            <i data-lucide="award" class="w-6 h-6"></i>
        </div>
    </div>

    <p class="mt-6 text-[10px] font-bold uppercase tracking-widest text-slate-500">
        Pendaftar yang sudah dinyatakan diterima.
    </p>

    <div class="mt-7 flex items-center gap-2 text-[9px] font-black uppercase tracking-widest text-emerald-700">
        <span class="h-2 w-2 bg-emerald-600 rounded-full"></span>
        Status: Lulus
    </div>
</div>

{{-- PENDING --}}
<div class="relative overflow-hidden rounded-[2.75rem] p-8
            bg-white/80 backdrop-blur-xl border border-amber-100
            shadow-[0_30px_90px_-70px_rgba(245,158,11,0.25)] group">

    <div class="absolute -top-16 -left-16 h-44 w-44 bg-amber-400/10 blur-[70px] rounded-full"></div>

    <p class="text-[10px] font-black uppercase tracking-[0.35em] text-amber-700">
        Pending Review
    </p>

    <div class="mt-4 flex items-end justify-between">
        <h3 class="text-5xl font-black tracking-tighter text-slate-900 leading-none">
            {{ $stats['pending'] }}
        </h3>

        <div class="relative">
            <div class="absolute -right-1 -top-1 h-3 w-3 bg-amber-500 rounded-full animate-ping"></div>
            <div class="h-12 w-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center shadow-lg shadow-amber-500/25 group-hover:scale-105 transition-transform">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <p class="mt-6 text-[10px] font-bold uppercase tracking-widest text-slate-500">
        Menunggu validasi admin / verifikasi berkas.
    </p>

    <div class="mt-7 flex items-center gap-2 text-[9px] font-black uppercase tracking-widest text-amber-700">
        <span class="h-2 w-2 bg-amber-500 rounded-full"></span>
        Status: Pending
    </div>
</div>

{{-- CHART --}}
<div class="md:col-span-3 relative overflow-hidden rounded-[3rem] p-10
            bg-white/80 backdrop-blur-xl border border-emerald-100
            shadow-[0_35px_100px_-80px_rgba(16,185,129,0.35)]">

    <div class="absolute -top-24 -right-24 h-64 w-64 bg-emerald-500/10 blur-[90px] rounded-full"></div>

    <div class="flex items-center justify-between gap-4 mb-8">
        <h4 class="text-[10px] font-black text-emerald-700 uppercase tracking-[0.35em] flex items-center gap-2 italic">
            <span class="h-2 w-2 bg-emerald-600 rounded-full animate-pulse"></span>
            Sebaran Jalur Pendaftaran
        </h4>

        <div class="px-4 py-2 rounded-full bg-emerald-50 border border-emerald-100 text-[9px] font-black uppercase tracking-widest text-emerald-700">
            Live Chart
        </div>
    </div>

    <div class="h-72">
        <canvas id="adminChart"></canvas>
    </div>

    <p class="mt-6 text-[10px] font-bold uppercase tracking-widest text-slate-500">
        Grafik distribusi pendaftar berdasarkan jalur masuk.
    </p>
</div>

            <div class="bg-slate-900/50 backdrop-blur-md rounded-[3rem] p-8 text-white border border-white/5">
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-500 mb-8 italic">Recent Entries</h4>
                <div class="space-y-6">
                    @foreach($recent as $r)
                    <div class="flex items-center gap-4 group cursor-default">
                        <div class="h-10 w-10 bg-emerald-500/10 rounded-xl flex items-center justify-center font-black text-xs text-emerald-500 border border-emerald-500/20 group-hover:bg-emerald-500 group-hover:text-white transition-all">
                            {{ substr($r->user->name, 0, 1) }}
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-[11px] font-black truncate text-slate-200 uppercase">{{ $r->user->name }}</p>
                            <p class="text-[9px] text-slate-500 uppercase font-bold tracking-tighter">{{ $r->no_pendaftaran }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        
        {{-- ========================================== --}}
        {{-- SECTION: STUDENT/PESERTA MODE             --}}
        {{-- ========================================== --}}
        <div class="max-w-7xl mx-auto space-y-8">
            <div class="relative overflow-hidden bg-emerald-600 rounded-[3rem] p-8 md:p-10 text-white shadow-2xl shadow-emerald-900/40 group">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-center md:text-left">
                <span class="inline-block px-4 py-1 bg-white/20 rounded-full text-[9px] font-black tracking-[0.2em] uppercase mb-4 border border-white/20">Portal Siswa</span>
                <h1 class="text-4xl md:text-5xl font-black italic tracking-tighter uppercase leading-none">
                    Halo, <span class="text-emerald-200">{{ Auth::user()->name }}</span>
                </h1>
                <p class="text-emerald-100 mt-2 font-medium uppercase text-[9px] tracking-[0.3em] opacity-80 italic">Sistem Admisi Sekolah Unggul Digital</p>
            </div>
            
            {{-- Bagian Kanan Header: Tidak akan kosong lagi --}}
            <div class="bg-black/20 backdrop-blur-xl border border-white/10 p-5 rounded-[2rem] text-center min-w-[150px]">
                <p class="text-[8px] font-black uppercase opacity-60 mb-2 tracking-widest">Status Akun</p>
                @if($pendaftar)
                    <span class="px-4 py-1.5 bg-emerald-500 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg">
                        {{ $pendaftar->status_verifikasi }}
                    </span>
                @else
                    <span class="px-4 py-1.5 bg-slate-700 rounded-full text-[10px] font-black uppercase tracking-widest opacity-80">
                        Belum Terdaftar
                    </span>
                @endif
            </div>
        </div>
        <div class="absolute -right-10 -top-10 h-64 w-64 bg-white/10 rounded-full blur-3xl group-hover:scale-110 transition-transform duration-1000"></div>
    </div>

            @if(!$pendaftar)
                {{-- KONDISI 1: BELUM DAFTAR --}}
               <div class="relative bg-[#0a1a1f]/80 border border-emerald-500/30 rounded-[3.5rem] p-16 text-center shadow-[0_0_50px_rgba(16,185,129,0.1)] backdrop-blur-md overflow-hidden">
        
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-emerald-500/10 blur-[100px] rounded-full pointer-events-none"></div>

        <div class="relative z-10">
            <div class="h-24 w-24 bg-gradient-to-br from-emerald-400 to-teal-600 rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-2xl shadow-emerald-500/40 rotate-6 group-hover:rotate-0 transition-transform duration-500">
                <i data-lucide="user-plus" class="text-white w-12 h-12"></i>
            </div>
            
            {{-- JUDUL: SEKARANG PAKAI GRADASI BIAR GAK CUMA PUTIH --}}
            <h2 class="text-4xl md:text-6xl font-black mb-6 uppercase tracking-tighter italic leading-none">
                <span class="text-white">ANTUM</span> 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-emerald-500 to-teal-400 drop-shadow-[0_0_15px_rgba(16,185,129,0.5)]">
                    BELUM TERDAFTAR!
                </span>
            </h2>
            
            {{-- DESKRIPSI: PAKAI WARNA EMERALD MUDA BIAR KONTRAS --}}
            <p class="text-emerald-100/70 text-sm md:text-base max-w-lg mx-auto mb-12 leading-relaxed font-bold uppercase tracking-[0.2em]">
                Segera lengkapi biodata sekarang untuk mendapatkan <span class="text-emerald-400">Kursi Spesial</span> di tahun akademik 2026.
            </p>

            <a href="{{ route('pendaftar.create') }}" class="group relative inline-flex items-center gap-4 px-16 py-6 bg-emerald-600 text-white rounded-[2rem] font-black uppercase tracking-[0.3em] text-[11px] transition-all duration-500 shadow-[0_20px_60px_rgba(16,185,129,0.4)] hover:bg-white hover:text-emerald-700 active:scale-95">
                <span class="relative z-10">MULAI DAFTAR SEKARANG</span>
                <i data-lucide="zap" class="w-5 h-5 relative z-10 fill-current animate-pulse"></i>
                
                {{-- Efek cahaya pas hover --}}
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
            </a>
        </div>
    </div>
            @else
                {{-- KONDISI 2: SUDAH DAFTAR --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-8">
                        
                        <div class="bg-white/[0.02] border border-white/5 rounded-[2.5rem] p-8 backdrop-blur-sm">
                            <h3 class="text-[10px] font-black text-emerald-500 uppercase tracking-[0.3em] mb-8 italic flex items-center gap-2">
                                <span class="h-2 w-2 bg-emerald-500 rounded-full animate-ping"></span> Realtime Progress
                            </h3>
                            <div class="grid grid-cols-4 gap-4">
                                @php
                                    $steps = [
                                        ['l' => 'Data', 'd' => true],
                                        ['l' => 'Berkas', 'd' => $pendaftar->foto ? true : false],
                                        ['l' => 'Review', 'd' => $pendaftar->status_verifikasi != 'Pending'],
                                        ['l' => 'Final', 'd' => $pendaftar->status_verifikasi == 'Lulus']
                                    ];
                                @endphp
                                @foreach($steps as $s)
                                <div class="text-center">
                                    <div class="h-1.5 w-full rounded-full mb-3 {{ $s['d'] ? 'bg-emerald-500 shadow-[0_0_15px_rgba(16,185,129,0.5)]' : 'bg-slate-800' }}"></div>
                                    <p class="text-[8px] font-black uppercase tracking-widest {{ $s['d'] ? 'text-emerald-400' : 'text-slate-600' }}">{{ $s['l'] }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        @if($pendaftar->status_verifikasi == 'Pending')
                           <div class="relative overflow-hidden rounded-[2.7rem] border border-amber-500/25 bg-gradient-to-br from-amber-500/10 via-slate-950/40 to-black/40 p-10 group shadow-[0_30px_80px_-30px_rgba(245,158,11,0.35)]">

    {{-- glow --}}
    <div class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-amber-400/15 blur-3xl group-hover:bg-amber-400/25 transition-all"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-white/5 blur-3xl"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-8">
        {{-- Icon + Status --}}
        <div class="shrink-0">
            <div class="h-16 w-16 bg-amber-500 rounded-3xl flex items-center justify-center rotate-3 group-hover:rotate-0 transition-transform shadow-xl shadow-amber-500/25">
                <i data-lucide="clock" class="text-white w-8 h-8"></i>
            </div>

            <div class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-black/20 border border-white/10 px-4 py-2">
                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-amber-300 shadow-[0_0_0_6px_rgba(252,211,77,0.15)]"></span>
                <span class="text-[10px] font-black uppercase tracking-[0.25em] text-white/90">Pending</span>
            </div>
        </div>

        {{-- Text --}}
        <div class="flex-1">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
                <div>
                    <h4 class="text-3xl font-black text-white italic uppercase tracking-tighter">
                        Dalam Peninjauan
                    </h4>
                    <p class="text-[11px] font-bold text-amber-300/80 uppercase tracking-widest mt-2 leading-relaxed">
                        Berkas antum sedang divalidasi oleh panitia PMB. Mohon tunggu update selanjutnya.
                    </p>

                    {{-- Info kecil biar berasa sistem --}}
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                            <p class="text-[9px] font-black uppercase tracking-widest text-white/50">Nomor</p>
                            <p class="mt-1 text-sm font-extrabold text-white">
                                {{ $pendaftar->no_pendaftaran ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                            <p class="text-[9px] font-black uppercase tracking-widest text-white/50">Estimasi</p>
                            <p class="mt-1 text-sm font-extrabold text-white">
                                1–2 Hari
                            </p>
                        </div>

                        <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                            <p class="text-[9px] font-black uppercase tracking-widest text-white/50">Terakhir Update</p>
                            <p class="mt-1 text-sm font-extrabold text-white">
                                {{ optional($pendaftar?->updated_at)->format('d M Y, H:i') ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <div class="flex flex-col gap-3 min-w-[230px]">
                    <a href="{{ route('pendaftar.download') }}" target="_blank"
                       class="w-full px-6 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.28em]
                              bg-amber-500 text-slate-950 hover:bg-amber-400 transition-all shadow-xl shadow-amber-500/25 text-center">
                        Download Kartu Registrasi
                    </a>

                    <a href="{{ route('pendaftar.create') }}"
                       class="w-full px-6 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.28em]
                              bg-white/5 border border-white/10 text-white hover:bg-white hover:text-slate-950 transition-all text-center">
                        Periksa Data
                    </a>
                </div>
            </div>

            {{-- Progress bar biar “wah” --}}
            <div class="mt-8">
                <div class="flex justify-between text-[10px] font-black uppercase tracking-widest text-white/60">
                    <span>Submit</span>
                    <span>Validasi</span>
                    <span>Hasil</span>
                </div>

                <div class="mt-3 h-2 w-full rounded-full bg-white/10 overflow-hidden">
                    <div class="h-full w-[62%] bg-gradient-to-r from-amber-400 to-amber-600 rounded-full shadow-[0_0_30px_rgba(245,158,11,0.35)]"></div>
                </div>

                <p class="mt-3 text-[10px] text-white/55 font-bold uppercase tracking-widest">
                    Status sekarang: <span class="text-amber-300 font-black">Validasi Berkas</span>
                </p>
            </div>
        </div>
    </div>
</div>
 @elseif($pendaftar->status_verifikasi == 'Lulus')

    {{-- CONFETTI: jalan sekali saja (biar nggak spam tiap refresh) --}}
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        (function () {
            const key = 'pmb_confetti_done_{{ $pendaftar->id ?? 'x' }}';
            if (sessionStorage.getItem(key)) return;
            sessionStorage.setItem(key, '1');

            const end = Date.now() + 2500; // 2.5 detik cukup (lebih smooth)
            const colors = ['#10b981', '#ffffff', '#059669'];

            (function frame() {
                confetti({ particleCount: 4, angle: 60, spread: 55, origin: { x: 0 }, colors });
                confetti({ particleCount: 4, angle: 120, spread: 55, origin: { x: 1 }, colors });
                if (Date.now() < end) requestAnimationFrame(frame);
            }());
        })();
    </script>

    <div class="relative overflow-hidden rounded-[3rem] border border-emerald-200/20 bg-gradient-to-br from-emerald-600 via-emerald-600 to-emerald-800 p-12 text-white shadow-2xl shadow-emerald-900/40 group">
        {{-- glow --}}
        <div class="pointer-events-none absolute -top-28 -left-28 h-96 w-96 rounded-full bg-white/10 blur-3xl group-hover:bg-white/15 transition-all"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 h-[28rem] w-[28rem] rounded-full bg-black/10 blur-3xl"></div>

        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/15 rounded-full text-[9px] font-black uppercase tracking-[0.28em] border border-white/15">
                        <span class="inline-flex h-2.5 w-2.5 rounded-full bg-lime-300 shadow-[0_0_0_6px_rgba(163,230,53,0.15)]"></span>
                        Final Result
                    </span>

                    <h2 class="text-4xl md:text-5xl font-black italic tracking-tighter uppercase leading-tight mt-5">
                        Mabruk! <br class="hidden md:block">Antum Diterima 🎉
                    </h2>

                    <p class="mt-3 text-[11px] font-bold uppercase tracking-widest text-white/80">
                        Silakan unduh SK kelulusan dan gabung grup untuk info daftar ulang.
                    </p>
                </div>

                <div class="rounded-3xl bg-black/10 border border-white/15 p-6 min-w-[260px]">
                    <p class="text-[9px] font-black uppercase tracking-widest text-white/60">Ringkasan</p>

                    <div class="mt-4 space-y-3">
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-white/55">No. Pendaftaran</span>
                            <span class="text-[10px] font-extrabold text-white text-right">
                                {{ $pendaftar->no_pendaftaran ?? '-' }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-white/55">Jalur</span>
                            <span class="text-[10px] font-extrabold text-white text-right">
                                {{ $pendaftar->jalur->nama_jalur ?? '-' }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-white/55">Prodi</span>
                            <span class="text-[10px] font-extrabold text-white text-right">
                                {{ $pendaftar->prodi ?? '-' }}
                            </span>
                        </div>

                        <div class="pt-3 border-t border-white/10 flex items-start justify-between gap-4">
                            <span class="text-[10px] font-black uppercase tracking-widest text-white/55">Update</span>
                            <span class="text-[10px] font-extrabold text-white text-right">
                                {{ optional($pendaftar->updated_at)->format('d M Y, H:i') ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CTA --}}
            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('pendaftar.download_sk') }}" target="_blank"
                   class="px-8 py-5 bg-slate-900 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.28em] shadow-xl hover:bg-white hover:text-slate-900 transition-all text-center w-full sm:w-auto">
                    Download SK Kelulusan
                </a>

                {{-- ganti link group WA sesuai kebutuhan --}}
                <a href="https://chat.whatsapp.com/ISI_LINK_GROUP_KAMU"
                   class="px-8 py-5 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.28em] hover:bg-white hover:text-emerald-700 transition-all text-center w-full sm:w-auto">
                    Gabung Group WhatsApp
                </a>

                <a href="{{ route('pendaftar.download') }}" target="_blank"
                   class="px-8 py-5 bg-white/5 border border-white/15 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.28em] hover:bg-white hover:text-emerald-700 transition-all text-center w-full sm:w-auto">
                    Download Kartu Registrasi
                </a>
            </div>
        </div>

        <i data-lucide="award" class="absolute right-[-30px] bottom-[-30px] w-72 h-72 opacity-10 rotate-12"></i>
    </div>

@else
    {{-- Ditolak / Tidak Lulus (boleh aku upgrade juga) --}}
    <div class="bg-rose-500/10 border border-rose-500/20 rounded-[2.5rem] p-12 text-center">
        <h4 class="text-2xl font-black text-rose-500 uppercase italic tracking-tighter">Tetap Semangat,</h4>
        <p class="text-xs text-slate-500 mt-4 font-medium uppercase tracking-widest">
            Saat ini belum bisa bergabung. Jalur pendaftaran lain masih menanti.
        </p>
    </div>
@endif


                  <div class="space-y-8">
  {{-- ===== SIDEBAR: RINGKASAN + QUICK ACTIONS (BRIGHT MODE FIX) ===== --}}
  <div class="bg-white border border-emerald-100 rounded-[2.5rem] p-8 relative overflow-hidden shadow-[0_24px_70px_-40px_rgba(16,185,129,0.35)]">
      <div class="absolute -right-16 -top-16 h-56 w-56 bg-emerald-400/15 rounded-full blur-3xl"></div>
      <div class="absolute -left-20 -bottom-20 h-64 w-64 bg-amber-400/10 rounded-full blur-3xl"></div>

      <h3 class="text-[10px] font-black text-emerald-600 uppercase tracking-[0.3em] mb-6 italic flex items-center gap-2">
          <span class="h-2 w-2 bg-emerald-500 rounded-full animate-pulse"></span>
          Dashboard Tools
      </h3>

      {{-- Ringkasan --}}
      <div class="grid grid-cols-2 gap-3">
          <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4">
              <p class="text-[9px] font-black uppercase tracking-widest text-slate-500">No. Pendaftaran</p>
              <p class="mt-1 text-[12px] font-extrabold text-slate-900 truncate">
                  {{ $pendaftar->no_pendaftaran ?? '-' }}
              </p>
          </div>

          @php
              $st = $pendaftar->status_verifikasi ?? 'Pending';
              $badge = match($st) {
                  'Lulus' => 'bg-emerald-600 text-white',
                  'Tidak Lulus' => 'bg-rose-600 text-white',
                  default => 'bg-amber-400 text-slate-900'
              };
          @endphp
          <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-4">
              <p class="text-[9px] font-black uppercase tracking-widest text-slate-500">Status</p>
              <p class="mt-2 inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $badge }}">
                  {{ $st }}
              </p>
          </div>

          <div class="col-span-2 rounded-2xl bg-emerald-50 border border-emerald-100 p-4">
              <p class="text-[9px] font-black uppercase tracking-widest text-slate-500">Jalur / Prodi</p>
              <p class="mt-1 text-[12px] font-extrabold text-slate-900 leading-snug">
                  {{ $pendaftar->jalur->nama_jalur ?? '-' }}
                  <span class="text-slate-400 font-black">•</span>
                  {{ $pendaftar->prodi ?? '-' }}
              </p>
          </div>
      </div>

      {{-- Status berkas --}}
      @php
          $fotoOk = !empty($pendaftar->foto);
          $ijazahOk = !empty($pendaftar->ijazah);
      @endphp

      <div class="mt-6 grid grid-cols-2 gap-3">
          <div class="rounded-2xl border p-4 {{ $fotoOk ? 'border-emerald-200 bg-emerald-100/60' : 'border-slate-200 bg-slate-50' }}">
              <p class="text-[9px] font-black uppercase tracking-widest {{ $fotoOk ? 'text-emerald-700' : 'text-slate-500' }}">Pas Foto</p>
              <p class="mt-1 text-[10px] font-black uppercase tracking-widest {{ $fotoOk ? 'text-slate-900' : 'text-slate-500' }}">
                  {{ $fotoOk ? 'Sudah Upload' : 'Belum Upload' }}
              </p>
          </div>

          <div class="rounded-2xl border p-4 {{ $ijazahOk ? 'border-emerald-200 bg-emerald-100/60' : 'border-slate-200 bg-slate-50' }}">
              <p class="text-[9px] font-black uppercase tracking-widest {{ $ijazahOk ? 'text-emerald-700' : 'text-slate-500' }}">Ijazah/SKL</p>
              <p class="mt-1 text-[10px] font-black uppercase tracking-widest {{ $ijazahOk ? 'text-slate-900' : 'text-slate-500' }}">
                  {{ $ijazahOk ? 'Sudah Upload' : 'Belum Upload' }}
              </p>
          </div>
      </div>

      {{-- Quick Actions --}}
      <div class="mt-8">
          <h4 class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-4 italic">Quick Actions</h4>

          <div class="grid grid-cols-1 gap-3">
              <a href="{{ route('pendaftar.create') }}"
                 class="flex justify-between items-center p-4 bg-white rounded-2xl hover:bg-emerald-600 group transition-all border border-slate-200 shadow-sm">
                  <span class="text-[9px] font-black uppercase text-slate-700 group-hover:text-white tracking-widest">
                      {{ (!$fotoOk || !$ijazahOk) ? 'Lengkapi & Upload Berkas' : 'Edit Data Pendaftaran' }}
                  </span>
                  <i data-lucide="{{ (!$fotoOk || !$ijazahOk) ? 'upload-cloud' : 'pencil' }}"
                     class="w-4 h-4 text-emerald-600 group-hover:text-white"></i>
              </a>

              <a href="{{ route('pendaftar.download') }}" target="_blank"
                 class="flex justify-between items-center p-4 bg-white rounded-2xl hover:bg-emerald-600 group transition-all border border-slate-200 shadow-sm">
                  <span class="text-[9px] font-black uppercase text-slate-700 group-hover:text-white tracking-widest">Download Kartu Registrasi</span>
                  <i data-lucide="download" class="w-4 h-4 text-emerald-600 group-hover:text-white"></i>
              </a>

              @if(($pendaftar->status_verifikasi ?? 'Pending') === 'Lulus')
                  <a href="{{ route('pendaftar.download_sk') }}" target="_blank"
                     class="flex justify-between items-center p-4 bg-emerald-50 rounded-2xl hover:bg-emerald-600 group transition-all border border-emerald-200 shadow-sm">
                      <span class="text-[9px] font-black uppercase text-emerald-700 group-hover:text-white tracking-widest">Download SK Kelulusan</span>
                      <i data-lucide="badge-check" class="w-4 h-4 text-emerald-700 group-hover:text-white"></i>
                  </a>
              @endif

              <a href="{{ route('profile.edit') }}"
                 class="flex justify-between items-center p-4 bg-white rounded-2xl hover:bg-emerald-600 group transition-all border border-slate-200 shadow-sm">
                  <span class="text-[9px] font-black uppercase text-slate-700 group-hover:text-white tracking-widest">Akun & Password</span>
                  <i data-lucide="settings" class="w-4 h-4 text-emerald-600 group-hover:text-white"></i>
              </a>
          </div>

          @if(!$fotoOk || !$ijazahOk)
              <div class="mt-5 rounded-2xl bg-amber-50 border border-amber-200 p-4">
                  <p class="text-[9px] font-black uppercase tracking-widest text-amber-700">
                      ⚠️ Berkas belum lengkap, segera upload biar bisa divalidasi.
                  </p>
              </div>
          @endif
      </div>
  </div>

  {{-- Help Desk (biar match bright) --}}
  <div class="bg-white p-8 rounded-[3rem] shadow-[0_25px_70px_-40px_rgba(0,0,0,0.25)] border border-slate-200">
      <h4 class="text-xl font-black text-slate-900 uppercase italic tracking-tighter">Help Desk</h4>
      <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mt-2 mb-6 leading-relaxed">
          Butuh bantuan teknis atau informasi pendaftaran?
      </p>
      <a href="https://wa.me/xxx" target="_blank"
         class="flex items-center justify-center gap-3 w-full py-4 bg-emerald-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-900 transition-all shadow-xl shadow-emerald-600/20">
          <i data-lucide="message-circle" class="w-4 h-4 text-white"></i>
          Hubungi Admin
      </a>
  </div>
</div>

                </div>
            @endif
        </div>
        @endrole
    </div>

    {{-- SCRIPTS --}}
    <script>
        lucide.createIcons();
        
        @role('admin')
        const ctx = document.getElementById('adminChart');
        if(ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartData->pluck('nama_jalur')) !!},
                    datasets: [{
                        label: 'Pendaftar',
                        data: {!! json_encode($chartData->pluck('total')) !!},
                        backgroundColor: '#10b981',
                        borderRadius: 12,
                        barThickness: 25
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { 
                        y: { display: false, grid: { display: false } }, 
                        x: { 
                            grid: { display: false }, 
                            ticks: { color: '#64748b', font: { weight: 'bold', size: 9 } } 
                        } 
                    }
                }
            });
        }
        @endrole
    </script>
    @role('admin')
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('adminChart');
    if (!canvas) {
        console.warn('Canvas adminChart tidak ditemukan');
        return;
    }

    const data = @json($chartData);

    if (!data || data.length === 0) {
        console.warn('Chart data kosong');
        return;
    }

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: data.map(item => item.nama_jalur),
            datasets: [{
                data: data.map(item => item.total),
                backgroundColor: [
                    '#10b981', // emerald
                    '#14b8a6', // teal
                    '#34d399',
                    '#6ee7b7'
                ],
                borderWidth: 0,
                hoverOffset: 12
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#065f46',
                        font: {
                            size: 10,
                            weight: 'bold'
                        },
                        usePointStyle: true,
                        boxWidth: 8
                    }
                },
                tooltip: {
                    backgroundColor: '#064e3b',
                    titleFont: { weight: 'bold' },
                    bodyFont: { size: 11 }
                }
            }
        }
    });

});
</script>
@endpush
@endrole
</x-app-layout>