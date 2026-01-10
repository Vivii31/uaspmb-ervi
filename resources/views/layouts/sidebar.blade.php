<aside class="fixed top-4 left-4 bottom-4 w-72 z-50 transition-all duration-500">
    <div class="h-full bg-white/70 backdrop-blur-2xl rounded-[3rem] border border-white shadow-[0_32px_64px_-15px_rgba(0,0,0,0.1)] flex flex-col overflow-hidden relative">
        
        <div class="absolute -top-24 -left-24 w-48 h-48 bg-indigo-500/20 blur-[80px] rounded-full"></div>
        <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-purple-500/20 blur-[80px] rounded-full"></div>

        <div class="p-8 relative">
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 bg-gradient-to-tr from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200 -rotate-6 group hover:rotate-0 transition-transform duration-500">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-black text-slate-800 tracking-tighter leading-tight">PMB<span class="text-indigo-600">PRO</span></h2>
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]">Academic System</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-2 relative overflow-y-auto">
    
    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] ml-4 mb-4">Main Menu</p>

    <a href="{{ route('dashboard') }}" class="group flex items-center px-4 py-4 text-sm font-black rounded-2xl transition-all duration-300 no-underline {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white shadow-xl shadow-slate-300' : 'text-slate-500 hover:bg-white hover:text-indigo-600' }}">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-indigo-400' : 'text-slate-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        Dashboard
    </a>

    @unlessrole('admin')
    <a href="{{ route('pendaftar.create') }}" class="group flex items-center px-4 py-4 text-sm font-black rounded-2xl transition-all duration-300 no-underline {{ request()->routeIs('pendaftar.create') ? 'bg-slate-900 text-white shadow-xl shadow-slate-300' : 'text-slate-500 hover:bg-white hover:text-indigo-600' }}">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('pendaftar.create') ? 'text-indigo-400' : 'text-slate-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        Registrasi PMB
    </a>
    @endunlessrole

    @role('admin')
    
    <a href="{{ route('admin.pendaftar.index') }}" class="group flex items-center px-4 py-4 text-sm font-black rounded-2xl transition-all duration-300 no-underline {{ request()->routeIs('admin.pendaftar.index') ? 'bg-slate-900 text-white shadow-xl shadow-slate-300' : 'text-slate-500 hover:bg-white hover:text-indigo-600' }}">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pendaftar.index') ? 'text-indigo-400' : 'text-slate-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        Semua Pendaftar
    </a>

    <a href="{{ route('admin.jalur.index') }}" class="group flex items-center px-4 py-4 text-sm font-black rounded-2xl transition-all duration-300 no-underline {{ request()->routeIs('admin.jalur.index') ? 'bg-slate-900 text-white shadow-xl shadow-slate-300' : 'text-slate-500 hover:bg-white hover:text-indigo-600' }}">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.jalur.index') ? 'text-indigo-400' : 'text-slate-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
        </svg>
        Jalur Masuk
    </a>
    @endrole

</nav>

        <div class="p-4 relative">
            <div class="bg-indigo-50/50 rounded-3xl p-4 flex items-center gap-3 border border-indigo-100/50">
                <div class="h-10 w-10 bg-indigo-600 rounded-xl flex items-center justify-center font-black text-white shadow-md">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex-1 overflow-hidden">
                    <h4 class="text-xs font-black text-slate-800 truncate">{{ Auth::user()->name }}</h4>
                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter">Verified User</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

<style>
    main { padding-left: 20rem; }
    @media (max-width: 1024px) {
        aside { transform: translateX(-110%); }
        main { padding-left: 0; }
    }
</style>