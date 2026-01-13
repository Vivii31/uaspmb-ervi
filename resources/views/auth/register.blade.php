<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | PMB SEKOLAH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@lucide/lucide"></script>
    <style>
        .glass-input { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); transition: all 0.3s; }
        .glass-input:focus { background: rgba(16, 185, 129, 0.05); border-color: #10b981; box-shadow: 0 0 20px rgba(16, 185, 129, 0.1); }
    </style>
</head>
<body class="bg-[#020617] antialiased flex items-center justify-center min-h-screen p-6 selection:bg-emerald-500 selection:text-white">
    
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute inset-0 bg-[url('https://play.tailwindcss.com/img/grid.svg')] bg-center opacity-10"></div>
        <div class="absolute top-[-20%] right-[-10%] w-[500px] h-[500px] bg-emerald-600/15 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-20%] left-[-10%] w-[500px] h-[500px] bg-teal-500/10 blur-[120px] rounded-full"></div>
    </div>

    <div class="relative z-10 w-full max-w-[550px]">
        
        <div class="flex justify-center mb-8">
            <div class="px-6 py-2 bg-emerald-500/10 border border-emerald-500/20 rounded-full backdrop-blur-md">
                <p class="text-[9px] font-black uppercase tracking-[0.3em] text-emerald-400">Student Admission Phase 1</p>
            </div>
        </div>

        <div class="bg-white/[0.02] backdrop-blur-3xl p-10 md:p-12 rounded-[3.5rem] border border-white/5 shadow-2xl">
            
            <div class="text-center mb-10">
                <h2 class="text-4xl font-black text-white italic uppercase tracking-tighter leading-none">Create <span class="text-emerald-500">Account</span></h2>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500 mt-3 italic leading-relaxed">Bergabunglah dengan ekosistem pendidikan terbaik</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                
                <div class="group">
                    <label class="text-[10px] font-black uppercase text-slate-500 ml-4 mb-1.5 block italic tracking-widest group-focus-within:text-emerald-400">Full Name</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-emerald-500">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                        </span>
                        <input type="text" name="name" :value="old('name')" required autofocus 
                            class="w-full pl-14 pr-6 py-4 glass-input rounded-2xl text-white font-bold placeholder:text-slate-600 outline-none" 
                            placeholder="Nama Lengkap Calon Siswa">
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5 ml-4" />
                </div>

                <div class="group">
                    <label class="text-[10px] font-black uppercase text-slate-500 ml-4 mb-1.5 block italic tracking-widest group-focus-within:text-emerald-400">Email Address</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-emerald-500">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" name="email" :value="old('email')" required 
                            class="w-full pl-14 pr-6 py-4 glass-input rounded-2xl text-white font-bold placeholder:text-slate-600 outline-none" 
                            placeholder="email@sekolah.sch.id">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5 ml-4" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="group">
                        <label class="text-[10px] font-black uppercase text-slate-500 ml-4 mb-1.5 block italic tracking-widest group-focus-within:text-emerald-400">Password</label>
                        <div class="relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-emerald-500">
                                <i data-lucide="key-round" class="w-4 h-4"></i>
                            </span>
                            <input type="password" name="password" required 
                                class="w-full pl-14 pr-6 py-4 glass-input rounded-2xl text-white font-bold placeholder:text-slate-600 outline-none" 
                                placeholder="••••••••">
                        </div>
                    </div>
                    <div class="group">
                        <label class="text-[10px] font-black uppercase text-slate-500 ml-4 mb-1.5 block italic tracking-widest group-focus-within:text-emerald-400">Confirm</label>
                        <div class="relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-emerald-500">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            </span>
                            <input type="password" name="password_confirmation" required 
                                class="w-full pl-14 pr-6 py-4 glass-input rounded-2xl text-white font-bold placeholder:text-slate-600 outline-none" 
                                placeholder="••••••••">
                        </div>
                    </div>
                    <div class="md:col-span-2">
                         <x-input-error :messages="$errors->get('password')" class="ml-4" />
                    </div>
                </div>

                <button type="submit" class="group relative w-full mt-4 py-5 bg-emerald-600 text-white font-black uppercase tracking-[0.2em] rounded-2xl overflow-hidden shadow-xl shadow-emerald-900/20 active:scale-95 transition-all text-xs">
                    <span class="relative z-10 flex items-center justify-center gap-3">
                        Daftar My Academy
                        <i data-lucide="sparkles" class="w-4 h-4 animate-pulse"></i>
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500 to-teal-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-white/5 text-center">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">
                    Sudah Punya Akun? <a href="{{ route('login') }}" class="text-emerald-400 hover:text-white ml-1 underline underline-offset-4 decoration-emerald-800">Sign In Langsung</a>
                </p>
            </div>
        </div>

        <div class="mt-8 text-center">
            <div class="inline-flex items-center gap-3 text-[8px] font-black uppercase tracking-[0.5em] text-slate-600">
                <i data-lucide="shield-check" class="w-3 h-3 text-emerald-600"></i>
                End-to-End Encryption Secured System
            </div>
        </div>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>