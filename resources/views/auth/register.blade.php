<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Join the Future | PMB PRO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#020202] antialiased selection:bg-indigo-500 selection:text-white">
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none bg-[#020202]">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff0a_1px,transparent_1px),linear-gradient(to_bottom,#ffffff0a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_80%_50%_at_50%_0%,#000_70%,transparent_110%)]"></div>
        
        <div class="absolute -top-[20%] -right-[10%] w-[60%] h-[60%] bg-purple-700/20 blur-[150px] rounded-full"></div>
        <div class="absolute top-[40%] -left-[10%] w-[40%] h-[40%] bg-indigo-700/20 blur-[150px] rounded-full"></div>
    </div>

    <div class="relative z-10 min-h-screen flex flex-row-reverse">
        <div class="hidden lg:flex w-1/2 p-12 items-center justify-center">
            <div class="max-w-md text-right">
                <div class="inline-flex h-14 w-14 bg-white text-black rounded-2xl items-center justify-center mb-8 -rotate-3 shadow-2xl shadow-white/10">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <h1 class="text-6xl font-black text-white italic tracking-tighter leading-none mb-4 uppercase">Start Your <br><span class="text-indigo-500">Legacy.</span></h1>
                <p class="text-slate-400 font-medium italic">Bergabunglah dengan ribuan mahasiswa lainnya. Proses mudah, sistem canggih, masa depan cerah.</p>
                
                <div class="mt-12 flex justify-end gap-4">
                    <div class="px-4 py-2 bg-white/5 border border-white/10 rounded-full text-[10px] font-black uppercase tracking-widest">Fast Track</div>
                    <div class="px-4 py-2 bg-white/5 border border-white/10 rounded-full text-[10px] font-black uppercase tracking-widest">Verified System</div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-12">
            <div class="w-full max-w-md bg-white/[0.03] backdrop-blur-2xl p-10 md:p-12 rounded-[3.5rem] border border-white/10 shadow-[0_32px_64px_-15px_rgba(0,0,0,0.5)]">
                <div class="mb-8">
                    <h2 class="text-3xl font-black text-white italic uppercase tracking-tighter">Create <span class="text-indigo-500">Account</span></h2>
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500 mt-2">Daftar Akun Calon Mahasiswa Baru</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2 italic tracking-widest">Full Name</label>
                        <input type="text" name="name" :value="old('name')" required autofocus 
                            class="w-full mt-1 px-6 py-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-white font-bold transition-all placeholder:text-slate-600" 
                            placeholder="Nama Lengkap Antum">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 ml-2 italic tracking-widest">Email Address</label>
                        <input type="email" name="email" :value="old('email')" required 
                            class="w-full mt-1 px-6 py-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-white font-bold transition-all placeholder:text-slate-600" 
                            placeholder="email@example.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-2 italic tracking-widest">Password</label>
                            <input type="password" name="password" required 
                                class="w-full mt-1 px-6 py-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-white font-bold transition-all" 
                                placeholder="••••••••">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400 ml-2 italic tracking-widest">Confirm</label>
                            <input type="password" name="password_confirmation" required 
                                class="w-full mt-1 px-6 py-4 bg-white/5 border border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-white font-bold transition-all" 
                                placeholder="••••••••">
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                        </div>
                    </div>

                    <div class="py-2">
                        <p class="text-[9px] text-slate-500 font-medium italic">
                            Dengan mendaftar, Antum menyetujui seluruh syarat dan ketentuan sistem PMB PRO.
                        </p>
                    </div>

                    <button type="submit" class="w-full py-5 bg-indigo-600 text-white font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-white hover:text-black transition-all shadow-xl shadow-indigo-500/20 active:scale-95 text-xs">
                        Create My Legacy
                    </button>
                </form>

                <div class="mt-10 pt-6 border-t border-white/5 text-center">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">
                        Sudah punya akun? <a href="{{ route('login') }}" class="text-white hover:text-indigo-500 ml-1 underline underline-offset-4">Login Disini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>