<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | PMB PRO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#020202] antialiased selection:bg-indigo-500 selection:text-white">
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none bg-[#020202]">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff0a_1px,transparent_1px),linear-gradient(to_bottom,#ffffff0a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_80%_50%_at_50%_0%,#000_70%,transparent_110%)]"></div>

    <div class="absolute -top-[20%] -left-[10%] w-[60%] h-[60%] bg-indigo-700/30 blur-[150px] rounded-full will-change-transform animate-pulse-slow"></div>
    <div class="absolute top-[10%] -right-[20%] w-[50%] h-[70%] bg-purple-700/20 blur-[150px] rounded-full will-change-transform"></div>
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[80%] h-[40%] bg-indigo-900/20 blur-[200px] rounded-full"></div>
</div>

    <div class="relative z-10 min-h-screen flex">
        <div class="hidden lg:flex w-1/2 p-12 items-end">
            <div class="max-w-md">
                <div class="h-14 w-14 bg-indigo-600 rounded-2xl flex items-center justify-center mb-8 rotate-3 shadow-2xl shadow-indigo-500/40">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h1 class="text-6xl font-black text-white italic tracking-tighter leading-none mb-4 uppercase">Unlock Your <br><span class="text-indigo-500">Potential.</span></h1>
                <p class="text-slate-400 font-medium">Masuk ke sistem PMB tercanggih untuk memulai perjalanan akademik Antum di masa depan.</p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-12">
            <div class="w-full max-w-md bg-white/[0.03] backdrop-blur-2xl p-10 md:p-14 rounded-[3.5rem] border border-white/10 shadow-[0_32px_64px_-15px_rgba(0,0,0,0.5)]">
                <div class="mb-10">
                    <h2 class="text-3xl font-black text-white italic uppercase tracking-tighter">Sign <span class="text-indigo-500">In</span></h2>
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500 mt-2">Kredensial Akses Mahasiswa & Admin</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2 italic tracking-widest">Email Address</label>
                        <input type="email" name="email" :value="old('email')" required autofocus 
                            class="w-full mt-2 px-6 py-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-white font-bold transition-all placeholder:text-slate-600" 
                            placeholder="name@university.ac.id">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2 italic tracking-widest">Password</label>
                        <input type="password" name="password" required 
                            class="w-full mt-2 px-6 py-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-white font-bold transition-all" 
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between text-[10px] font-black uppercase px-2">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-500 hover:text-white transition-colors">
                            <input type="checkbox" name="remember" class="rounded-sm bg-white/5 border-white/10 text-indigo-600 focus:ring-0">
                            <span>Ingat Saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-indigo-500 hover:text-white transition-colors">Lupa Sandi?</a>
                    </div>

                    <button type="submit" class="w-full py-5 bg-white text-black font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-indigo-600 hover:text-white transition-all shadow-xl shadow-white/5 active:scale-95 text-xs">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-12 pt-8 border-t border-white/5 text-center">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-white hover:text-indigo-500 ml-1">Bikin Baru</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>