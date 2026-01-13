<aside class="fixed top-6 left-6 bottom-6 w-72 z-50 hidden lg:block">
    <div class="h-full rounded-[2.75rem] bg-white/80 backdrop-blur-xl border border-emerald-100 shadow-[0_30px_90px_-60px_rgba(16,185,129,0.55)] relative overflow-hidden">

        {{-- Glow --}}
        <div class="absolute -top-24 -left-24 w-56 h-56 bg-emerald-500/20 blur-[90px] rounded-full"></div>
        <div class="absolute -bottom-24 -right-24 w-56 h-56 bg-teal-500/20 blur-[90px] rounded-full"></div>

        {{-- Brand --}}
        <div class="p-8 relative">
            <div class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-emerald-50 transition-all border border-transparent hover:border-emerald-100 group">
                <div class="h-12 w-12 bg-gradient-to-br from-emerald-400 to-emerald-700 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20 -rotate-6 group-hover:rotate-0 transition-transform duration-500">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-black text-slate-900 tracking-tighter leading-tight uppercase italic">
                        PMB<span class="text-emerald-600">SEKOLAH</span>
                    </h2>
                    <p class="text-[9px] font-bold text-emerald-600/70 uppercase tracking-[0.2em]">
                        Smart Admission
                    </p>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="px-6 pb-6 space-y-3 relative overflow-y-auto">
            <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.4em] ml-4 mb-4 italic">
                Main Navigation
            </p>

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="group flex items-center px-6 py-4 text-[10px] font-black uppercase tracking-widest rounded-[1.5rem] transition-all duration-300 no-underline
               {{ request()->routeIs('dashboard')
                    ? 'bg-emerald-600 text-white shadow-xl shadow-emerald-600/25'
                    : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200/60 hover:border-emerald-100'
               }}">
                <svg class="w-5 h-5 mr-4
                    {{ request()->routeIs('dashboard') ? 'text-white' : 'text-emerald-600 group-hover:text-emerald-700' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            @unlessrole('admin')
            {{-- Form PMB --}}
            <a href="{{ route('pendaftar.create') }}"
               class="group flex items-center px-6 py-4 text-[10px] font-black uppercase tracking-widest rounded-[1.5rem] transition-all duration-300 no-underline
               {{ request()->routeIs('pendaftar.create')
                    ? 'bg-emerald-600 text-white shadow-xl shadow-emerald-600/25'
                    : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200/60 hover:border-emerald-100'
               }}">
                <svg class="w-5 h-5 mr-4
                    {{ request()->routeIs('pendaftar.create') ? 'text-white' : 'text-emerald-600 group-hover:text-emerald-700' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Formulir PMB
            </a>
            @endunlessrole

            @role('admin')
            <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.4em] ml-4 mt-6 mb-4 italic">
                Management
            </p>

            {{-- Data Siswa --}}
            <a href="{{ route('admin.pendaftar.index') }}"
               class="group flex items-center px-6 py-4 text-[10px] font-black uppercase tracking-widest rounded-[1.5rem] transition-all duration-300 no-underline
               {{ request()->routeIs('admin.pendaftar.index')
                    ? 'bg-emerald-600 text-white shadow-xl shadow-emerald-600/25'
                    : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200/60 hover:border-emerald-100'
               }}">
                <svg class="w-5 h-5 mr-4
                    {{ request()->routeIs('admin.pendaftar.index') ? 'text-white' : 'text-emerald-600 group-hover:text-emerald-700' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Data Siswa
            </a>

            {{-- Jalur Masuk --}}
            <a href="{{ route('admin.jalur.index') }}"
               class="group flex items-center px-6 py-4 text-[10px] font-black uppercase tracking-widest rounded-[1.5rem] transition-all duration-300 no-underline
               {{ request()->routeIs('admin.jalur.index')
                    ? 'bg-emerald-600 text-white shadow-xl shadow-emerald-600/25'
                    : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200/60 hover:border-emerald-100'
               }}">
                <svg class="w-5 h-5 mr-4
                    {{ request()->routeIs('admin.jalur.index') ? 'text-white' : 'text-emerald-600 group-hover:text-emerald-700' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                Jalur Masuk
            </a>
            @endrole
        </nav>

        {{-- Footer user --}}
        <div class="p-6">
            <div class="bg-emerald-50 rounded-[2rem] p-4 border border-emerald-100 flex items-center gap-3">
                <div class="h-10 w-10 bg-emerald-600 rounded-xl flex items-center justify-center font-black text-white shadow-lg shadow-emerald-500/20">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>

                <div class="flex-1 overflow-hidden">
                    <h4 class="text-[10px] font-black text-slate-900 truncate uppercase">
                        {{ Auth::user()->name }}
                    </h4>
                    <p class="text-[8px] font-bold text-emerald-700 uppercase tracking-tighter">
                        Verified Portal
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="p-2 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                            title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

    </div>
</aside>
