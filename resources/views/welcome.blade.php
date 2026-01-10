<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PMB PRO | Future Gateway</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@lucide/lucide"></script>
    <style>
        @keyframes blob { 0% { transform: translate(0px, 0px) scale(1); } 33% { transform: translate(30px, -50px) scale(1.1); } 66% { transform: translate(-20px, 20px) scale(0.9); } 100% { transform: translate(0px, 0px) scale(1); } }
        .animate-blob { animation: blob 7s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
    </style>
</head>
<body class="bg-[#050505] antialiased overflow-x-hidden selection:bg-indigo-500 selection:text-white text-white">
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-indigo-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <div class="relative min-h-screen flex flex-col items-center justify-center px-6">
        <nav class="fixed top-0 w-full p-8 flex justify-between items-center z-50">
            <div class="flex items-center gap-2">
                <div class="h-10 w-10 bg-indigo-600 rounded-xl flex items-center justify-center rotate-3 shadow-lg shadow-indigo-500/50">
                    <i data-lucide="zap" class="w-6 h-6 text-white"></i>
                </div>
                <h2 class="text-xl font-black tracking-tighter italic uppercase">PMB<span class="text-indigo-500">PRO</span></h2>
            </div>
            <div class="flex gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-[10px] font-black uppercase tracking-widest px-6 py-3 bg-white/5 border border-white/10 rounded-full hover:bg-white/10 transition-all">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-widest px-6 py-3 text-slate-400 hover:text-white transition-all">Login</a>
                        <a href="{{ route('register') }}" class="text-[10px] font-black uppercase tracking-widest px-6 py-3 bg-indigo-600 rounded-full shadow-xl shadow-indigo-500/20 hover:scale-105 transition-all">Daftar Sekarang</a>
                    @endauth
                @endif
            </div>
        </nav>

        <main class="text-center mt-20">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-500/10 border border-indigo-500/20 mb-8 animate-bounce">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-400">Pendaftaran 2026/2027 Telah Dibuka</span>
            </div>
            
            <h1 class="text-7xl md:text-9xl font-black tracking-tighter italic uppercase leading-[0.85] mb-8">
                GATEWAY TO <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500">EXCELLENCE</span>
            </h1>

            <p class="max-w-xl mx-auto text-slate-400 text-lg font-medium leading-relaxed mb-12">
                Sistem Penerimaan Mahasiswa Baru berbasis AI yang dirancang untuk masa depan akademik Antum. Cepat, Transparan, dan Tanpa Ribet.
            </p>

            <div class="flex flex-col md:flex-row gap-6 justify-center items-center">
                <a href="{{ route('register') }}" class="group relative px-12 py-6 bg-white text-black font-black uppercase tracking-widest rounded-2xl overflow-hidden shadow-2xl transition-all hover:scale-105 active:scale-95">
                    <span class="relative z-10 flex items-center gap-3">
                        Mulai Registrasi
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-2 transition-transform"></i>
                    </span>
                </a>
                <div class="flex -space-x-4">
                    <div class="h-12 w-12 rounded-full border-4 border-[#050505] bg-slate-800 flex items-center justify-center text-[10px] font-bold">+1k</div>
                    <div class="h-12 w-12 rounded-full border-4 border-[#050505] bg-indigo-500 flex items-center justify-center text-[10px] font-bold">MHS</div>
                </div>
                <p class="text-xs text-slate-500 font-bold uppercase tracking-widest">Telah bergabung bulan ini</p>
            </div>
        </main>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>