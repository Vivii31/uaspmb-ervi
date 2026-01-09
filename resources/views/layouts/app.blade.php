<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PMB PRO') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* CSS Khusus agar konten tidak tertutup sidebar */
            @media (min-width: 1024px) {
                .main-content {
                    padding-left: 20rem; /* Jarak pas buat sidebar lebar 72 (18rem) + gap */
                }
            }
            
            /* Custom Scrollbar biar makin wah */
            ::-webkit-scrollbar { width: 5px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#f8fafc]">
        <div class="min-h-screen relative">
            
            @include('layouts.sidebar')

            <main class="main-content min-h-screen transition-all duration-500">
                <div class="lg:hidden p-4 bg-white shadow-sm flex justify-between items-center mb-6">
                    <span class="font-black text-indigo-600">PMB PRO</span>
                    <button class="p-2 bg-slate-100 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" /></svg>
                    </button>
                </div>

                <div class="p-4 md:p-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>