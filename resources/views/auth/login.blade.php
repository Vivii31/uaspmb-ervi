<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secure Login | PMB SEKOLAH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@lucide/lucide"></script>
</head>
<body class="bg-[#020617] antialiased flex items-center justify-center min-h-screen p-6 selection:bg-emerald-500 selection:text-white">
    
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute inset-0 bg-[url('https://play.tailwindcss.com/img/grid.svg')] bg-center opacity-10"></div>
        
        <div class="absolute top-[20%] left-[10%] w-[400px] h-[400px] bg-emerald-600/20 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[10%] right-[10%] w-[300px] h-[300px] bg-teal-500/10 blur-[100px] rounded-full"></div>
    </div>

    <div class="relative z-10 w-full max-w-[450px]">
        
        <div class="absolute -top-6 -right-6 h-20 w-20 bg-emerald-500 rounded-3xl rotate-12 flex items-center justify-center shadow-2xl shadow-emerald-500/40 border-4 border-[#020617] animate-bounce duration-[3s]">
            <i data-lucide="shield-check" class="w-10 h-10 text-white"></i>
        </div>

        <div class="bg-white/[0.03] backdrop-blur-3xl p-10 md:p-14 rounded-[3.5rem] border border-white/10 shadow-[0_32px_64px_-15px_rgba(0,0,0,0.5)]">
            
            <div class="text-center mb-10">
                <div class="inline-flex items-center gap-2 mb-4">
                    <div class="h-8 w-8 bg-emerald-500 rounded-lg flex items-center justify-center">
                        <i data-lucide="graduation-cap" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xs font-black tracking-[0.3em] uppercase text-emerald-500">Official Portal</span>
                </div>
                <h2 class="text-3xl font-black text-white italic uppercase tracking-tighter">Sign <span class="text-emerald-500">In</span></h2>
                <p class="text-[9px] font-bold uppercase tracking-[0.2em] text-slate-500 mt-2 italic">Akses Sistem Admisi Sekolah Unggul</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                <div class="group">
                    <label class="text-[10px] font-black uppercase text-slate-400 ml-4 mb-2 block italic tracking-widest group-focus-within:text-emerald-400 transition-colors">Email Address</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-emerald-500 transition-colors">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" name="email" :value="old('email')" required autofocus 
                            class="w-full pl-14 pr-6 py-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white font-bold transition-all placeholder:text-slate-600 outline-none" 
                            placeholder="admin@sekolah.sch.id">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 ml-4" />
                </div>

                <div class="group">
                    <label class="text-[10px] font-black uppercase text-slate-400 ml-4 mb-2 block italic tracking-widest group-focus-within:text-emerald-400 transition-colors">Password</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-emerald-500 transition-colors">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </span>
                        <input type="password" name="password" required 
                            class="w-full pl-14 pr-6 py-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white font-bold transition-all placeholder:text-slate-600 outline-none" 
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 ml-4" />
                </div>

                <div class="flex items-center justify-between text-[9px] font-black uppercase px-2">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-500 hover:text-emerald-400 transition-colors group">
                        <input type="checkbox" name="remember" class="rounded-sm bg-white/5 border-white/10 text-emerald-600 focus:ring-0">
                        <span>Ingat Sesi Saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-emerald-500 hover:text-white transition-colors">Lupa Password?</a>
                    @endif
                </div>

                <button type="submit" class="group relative w-full py-5 bg-emerald-600 text-white font-black uppercase tracking-[0.2em] rounded-2xl overflow-hidden shadow-xl shadow-emerald-900/20 active:scale-95 transition-all text-[11px]">
                    <span class="relative z-10 flex items-center justify-center gap-3">
                        Masuk ke Dashboard
                        <i data-lucide="chevron-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500 to-teal-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-white/5 text-center">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">
                    Belum Terdaftar? <a href="{{ route('register') }}" class="text-white hover:text-emerald-500 ml-1 underline underline-offset-4 decoration-emerald-500">Buat Akun Siswa</a>
                </p>
            </div>
        </div>

        <div class="mt-8 flex justify-center items-center gap-6">
            <div class="flex items-center gap-2 text-[8px] font-bold text-slate-500 uppercase tracking-widest">
                <span class="h-1.5 w-1.5 bg-emerald-500 rounded-full animate-ping"></span>
                Server Online
            </div>
            <div class="h-1 w-1 bg-slate-700 rounded-full"></div>
            <div class="flex items-center gap-2 text-[8px] font-bold text-slate-500 uppercase tracking-widest">
                <i data-lucide="lock" class="w-2.5 h-2.5"></i>
                SSL Encrypted
            </div>
        </div>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>