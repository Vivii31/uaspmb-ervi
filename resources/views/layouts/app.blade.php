<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PMB PRO') }}</title>

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    {{-- Vendor CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Page styles --}}
    @stack('styles')

    <style>
        /* scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* smooth content entrance */
        .fade-in { animation: fadeIn .4s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* toastr color match */
        #toast-container > .toast-success { background-color: #059669; }
        #toast-container > .toast-error   { background-color: #ef4444; }
        #toast-container > .toast-info    { background-color: #0ea5e9; }
        #toast-container > .toast-warning { background-color: #f59e0b; }

        /* POSISI TENGAH ATAS */
#toast-container.toast-top-center {
    top: 24px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
}

/* CARD TOAST */
#toast-container > div {
    width: 420px;
    max-width: calc(100vw - 32px);
    padding: 18px 22px;
    border-radius: 22px;
    backdrop-filter: blur(14px);
    box-shadow: 0 30px 80px -40px rgba(16,185,129,.55);
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
}

/* SUCCESS */
.toast-success {
    background: linear-gradient(135deg, #059669, #10b981);
    color: white;
}

/* INFO */
.toast-info {
    background: linear-gradient(135deg, #0ea5e9, #38bdf8);
    color: white;
}

/* ERROR */
.toast-error {
    background: linear-gradient(135deg, #ef4444, #f87171);
    color: white;
}

/* TITLE */
.toast-title {
    font-size: 11px;
    font-weight: 900;
    margin-bottom: 6px;
}

/* MESSAGE */
.toast-message {
    font-size: 10px;
    opacity: .95;
}

/* PROGRESS BAR */
.toast-progress {
    background-color: rgba(255,255,255,.85);
    height: 4px;
    border-radius: 99px;
}
    </style>
</head>

<body class="font-sans antialiased bg-gradient-to-br from-emerald-50 via-white to-emerald-50" x-data="{ isSidebarOpen:false }">

<div class="min-h-screen relative">

    {{-- Sidebar (desktop + slide mobile) --}}
    <div
        :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 w-[18rem] lg:w-[19rem] transition-transform duration-300"
    >
        @include('layouts.sidebar')
    </div>

    {{-- Overlay (mobile) --}}
    <div
        x-show="isSidebarOpen"
        @click="isSidebarOpen=false"
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 lg:hidden"
        x-transition.opacity
    ></div>

    {{-- Main wrapper --}}
    <div class="lg:pl-[19rem]">
        {{-- Topbar (mobile) --}}
        <div class="lg:hidden sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-emerald-100">
            <div class="px-4 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-2xl bg-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-600/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.25em] text-emerald-600">PMB</p>
                        <p class="text-xs font-extrabold text-slate-900 tracking-tight">Portal Pendaftaran</p>
                    </div>
                </div>

                <button
                    @click="isSidebarOpen = !isSidebarOpen"
                    class="p-2 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 hover:bg-emerald-600 hover:text-white transition-all"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!isSidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                        <path x-show="isSidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Content --}}
        <main class="px-4 md:px-10 py-6 md:py-10 fade-in">
            {{ $slot }}
        </main>
    </div>
</div>

{{-- ================== SCRIPTS (URUTAN BENAR) ================== --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    // Toastr config
    toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: "toast-top-center",
    timeOut: 3500,
    extendedTimeOut: 1500,
    showDuration: 300,
    hideDuration: 300,
    showMethod: "fadeIn",
    hideMethod: "fadeOut",
    preventDuplicates: true,
    newestOnTop: true
};

    // Flash messages
    @if(session('success'))
    toastr.success(@json(session('success')), "BERHASIL 🎉");
@endif

@if(session('error'))
    toastr.error(@json(session('error')), "GAGAL ❌");
@endif

@if(session('info'))
    toastr.info(@json(session('info')), "INFO");
@endif
 

    // Validasi error global (opsional)
   @if($errors->any())
Swal.fire({
    title: 'DATA BELUM LENGKAP',
    text: 'Masih ada isian yang perlu diperbaiki.',
    icon: 'warning',
    confirmButtonText: 'PERBAIKI',
    confirmButtonColor: '#059669',
    background: '#ecfdf5',
    color: '#064e3b',
    customClass: {
        popup: 'rounded-[2rem] shadow-2xl',
        confirmButton: 'rounded-xl px-10 py-3 font-black uppercase text-xs'
    }
});
@endif

</script>

@stack('scripts')

</body>
</html>
