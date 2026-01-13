<nav x-data="{ open: false }" class="lg:hidden bg-[#020617]/80 backdrop-blur-xl border-b border-white/5 sticky top-0 z-[60]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <div class="shrink-0 flex items-center gap-3">
                    <div class="h-9 w-9 bg-emerald-600 rounded-xl flex items-center justify-center rotate-6 shadow-lg shadow-emerald-500/20">
                        <i data-lucide="graduation-cap" class="text-white w-5 h-5"></i>
                    </div>
                    <h2 class="text-lg font-black text-white italic tracking-tighter uppercase">PMB<span class="text-emerald-500">SEKOLAH</span></h2>
                </div>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-xl text-emerald-500 hover:bg-emerald-500/10 transition-all duration-300">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0a1a1f] border-t border-white/5">
        <div class="pt-4 pb-6 space-y-2 px-6">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white font-black uppercase tracking-widest text-[10px]">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @role('admin')
                <x-responsive-nav-link :href="route('admin.pendaftar.index')" :active="request()->routeIs('admin.pendaftar.*')" class="text-white font-black uppercase tracking-widest text-[10px]">
                    {{ __('Data Pendaftar') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link :href="route('admin.jalur.index')" :active="request()->routeIs('admin.jalur.*')" class="text-white font-black uppercase tracking-widest text-[10px]">
                    {{ __('Master Jalur') }}
                </x-responsive-nav-link>
            @endrole

            <hr class="border-white/5 my-4">

            <x-responsive-nav-link :href="route('profile.edit')" class="text-slate-400 font-black uppercase tracking-widest text-[10px]">
                {{ __('Profile Settings') }}
            </x-responsive-nav-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="text-rose-500 font-black uppercase tracking-widest text-[10px]">
                    {{ __('Log Out System') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>