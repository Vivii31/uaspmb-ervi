<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PMB PRO') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <style>
    /* Custom Toastr biar matching sama tema Indigo Amang */
    #toast-container > .toast-success { background-color: #4f46e5; }
    #toast-container > .toast-error { background-color: #ef4444; }
</style>
<script>
    $(document).ready(function() {
        // Setting Toastr
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000",
        };

        // Tangkap Flash Message dari Laravel
        @if(session('success'))
            toastr.success("{{ session('success') }}", "BERHASIL!");
        @endif

        @if(session('error'))
            toastr.error("{{ session('error') }}", "WADUH!");
        @endif
        
        @if(session('info'))
            toastr.info("{{ session('info') }}", "INFO");
        @endif
    });
</script>
    <style>
    .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #4f46e5 !important; color: white !important; border-radius: 12px; border: none; }
    table.dataTable.no-footer { border-bottom: 1px solid #f1f5f9 !important; }
    </style>
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            @media (min-width: 1024px) {
                .main-content {
                    padding-left: 20rem; 
                }
            }
            
            ::-webkit-scrollbar { width: 5px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }

            /* Animasi masuk buat konten biar smooth */
            .fade-in {
                animation: fadeIn 0.5s ease-in-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#f8fafc]" x-data="{ isSidebarOpen: false }">
        <div class="min-h-screen relative">
            
            <div :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
                 class="transition-transform duration-300 fixed inset-y-0 left-0 z-50">
                @include('layouts.sidebar')
            </div>

            <div x-show="isSidebarOpen" 
                 @click="isSidebarOpen = false" 
                 class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden"
                 x-transition:enter="transition opacity-100 ease-out duration-300"
                 x-transition:leave="transition opacity-0 ease-in duration-200">
            </div>

            <main class="main-content min-h-screen transition-all duration-500">
                <div class="lg:hidden p-4 bg-white/80 backdrop-blur-md sticky top-0 z-30 shadow-sm flex justify-between items-center mb-2">
                    <span class="font-black text-indigo-600 tracking-tighter italic text-xl">PMB PRO</span>
                    <button @click="isSidebarOpen = !isSidebarOpen" class="p-2 bg-slate-100 rounded-2xl text-slate-600 hover:bg-indigo-600 hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!isSidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                            <path x-show="isSidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-4 md:p-10 fade-in">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            // Alert Toast Style (Biar gak kegedean buat error kecil)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            @if(session('success'))
                Swal.fire({
                    title: 'BERHASIL!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonText: 'OKE MANG!',
                    confirmButtonColor: '#4f46e5',
                    customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl px-10 py-3 font-black uppercase text-xs' }
                });
            @endif

            @if(session('info'))
                Swal.fire({
                    title: 'WADUH!',
                    text: "{{ session('info') }}",
                    icon: 'info',
                    confirmButtonText: 'PAHAM MANG!',
                    confirmButtonColor: '#f59e0b',
                    customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl px-10 py-3 font-black uppercase text-xs' }
                });
            @endif

            // Tambahan: Notifikasi Error Validasi
            @if($errors->any())
                Swal.fire({
                    title: 'ERROR!',
                    text: "Ada data yang belum beres, Mang. Cek lagi ya!",
                    icon: 'error',
                    confirmButtonText: 'SIAP!',
                    confirmButtonColor: '#ef4444',
                    customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl px-10 py-3 font-black uppercase text-xs' }
                });
            @endif
        </script>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    </body>
</html>