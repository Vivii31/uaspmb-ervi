<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PMB SEKOLAH | Excellence Start Here</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@lucide/lucide"></script>
    <style>
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-20px); } 100% { transform: translateY(0px); } }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .glass-card { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="bg-[#020617] antialiased overflow-x-hidden selection:bg-emerald-500 selection:text-white text-white font-sans">
    
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_farthest-side_at_50%_0%,#064e3b_0%,transparent_100%)] opacity-40"></div>
        
        <div class="absolute inset-0 bg-[url('https://play.tailwindcss.com/img/grid.svg')] bg-center [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-20"></div>
        
        <div class="absolute top-[-10%] left-[-5%] w-[40%] h-[40%] bg-emerald-600/20 blur-[120px] rounded-full animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-5%] w-[40%] h-[40%] bg-teal-600/10 blur-[120px] rounded-full animate-pulse"></div>
    </div>

    <div class="relative z-10 min-h-screen flex flex-col items-center">
        
        <nav class="fixed top-8 w-[90%] max-w-6xl mx-auto px-6 py-3 flex justify-between items-center z-50 bg-[#0a101f]/60 backdrop-blur-2xl border border-white/5 rounded-full shadow-[0_20px_50px_rgba(0,0,0,0.3)]">
            <div class="flex items-center gap-3 ml-2">
                <div class="h-9 w-9 bg-emerald-500 rounded-xl flex items-center justify-center rotate-6 group-hover:rotate-0 transition-transform shadow-lg shadow-emerald-500/30">
                    <i data-lucide="graduation-cap" class="w-5 h-5 text-white"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-black tracking-tighter uppercase leading-none">PMB<span class="text-emerald-500">SEKOLAH</span></span>
                    <span class="text-[7px] font-bold tracking-[0.4em] text-emerald-500/60 uppercase">High School</span>
                </div>
            </div>

            <div class="flex items-center gap-6">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-[10px] font-black uppercase tracking-widest px-6 py-2.5 bg-emerald-600 text-white rounded-full hover:bg-emerald-500 transition-all">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-white transition-all hidden sm:block">Sign In</a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 bg-white text-black text-[10px] font-black uppercase tracking-widest rounded-full hover:bg-emerald-500 hover:text-white transition-all shadow-lg shadow-white/5">Daftar</a>
                    @endauth
                @endif
            </div>
        </nav>

        <main class="flex-1 flex flex-col items-center justify-center pt-32 pb-20 px-6 text-center max-w-5xl">
            
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500/5 border border-emerald-500/10 mb-8 animate-fade-in">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="text-[9px] font-black uppercase tracking-[0.2em] text-emerald-400/80">Pendaftaran Siswa Baru 2026/2027</span>
            </div>

            <h1 class="text-6xl md:text-8xl font-black tracking-tighter italic uppercase leading-[0.9] mb-8">
                FUTURE LEADERS <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-300 to-emerald-600">START HERE.</span>
            </h1>

            <p class="max-w-2xl mx-auto text-slate-400 text-lg md:text-xl font-medium leading-relaxed mb-12">
                Sistem Admisi Sekolah Unggul yang memudahkan langkah pertama Antum menuju prestasi dunia. Cepat, Transparan, & Modern.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 items-center mb-24">
                <a href="{{ route('register') }}" class="group relative px-10 py-5 bg-emerald-600 text-white font-black uppercase tracking-widest rounded-2xl overflow-hidden transition-all hover:scale-105 active:scale-95 shadow-2xl shadow-emerald-900/20">
                    <span class="relative z-10 flex items-center gap-3">
                        Join The Academy
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-emerald-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </a>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 max-w-[150px] text-left sm:ml-4 border-l border-white/10 pl-4">
                    Telah melayani <span class="text-white">1,200+</span> Pendaftar Bulan Ini
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full text-left">
                <div class="glass-card p-8 rounded-[2.5rem] group hover:bg-emerald-500 transition-all duration-500 animate-float">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center mb-6 group-hover:bg-white/20">
                        <i data-lucide="zap" class="w-6 h-6 text-emerald-500 group-hover:text-white"></i>
                    </div>
                    <h3 class="font-black italic uppercase tracking-tighter text-xl group-hover:text-white">Proses Cepat</h3>
                    <p class="text-xs text-slate-400 mt-2 font-medium group-hover:text-white/80">Daftar hanya dalam 5 menit melalui sistem digital terintegrasi.</p>
                </div>

                <div class="glass-card p-8 rounded-[2.5rem] group hover:bg-emerald-500 transition-all duration-500 animate-float [animation-delay:1s]">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center mb-6 group-hover:bg-white/20">
                        <i data-lucide="shield-check" class="w-6 h-6 text-emerald-500 group-hover:text-white"></i>
                    </div>
                    <h3 class="font-black italic uppercase tracking-tighter text-xl group-hover:text-white">Verifikasi Aman</h3>
                    <p class="text-xs text-slate-400 mt-2 font-medium group-hover:text-white/80">Seluruh dokumen Antum tersimpan aman dalam enkripsi server kami.</p>
                </div>

                <div class="glass-card p-8 rounded-[2.5rem] group hover:bg-emerald-500 transition-all duration-500 animate-float [animation-delay:2s]">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center mb-6 group-hover:bg-white/20">
                        <i data-lucide="bar-chart-3" class="w-6 h-6 text-emerald-500 group-hover:text-white"></i>
                    </div>
                    <h3 class="font-black italic uppercase tracking-tighter text-xl group-hover:text-white">Hasil Realtime</h3>
                    <p class="text-xs text-slate-400 mt-2 font-medium group-hover:text-white/80">Pantau status kelulusan langsung dari dashboard personal Antum.</p>
                </div>
            </div>
        </main>

        <footer class="w-full py-12 border-t border-white/5 flex flex-col items-center">
            <p class="text-[9px] font-black uppercase tracking-[0.4em] text-slate-600">© 2026 PMB SEKOLAH UNGGUL • Professional Admission System</p>
        </footer>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>