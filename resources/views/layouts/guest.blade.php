<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KosKu') }} — Masuk / Daftar</title>

        <!-- Favicon KosKu -->
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234f46e5'/%3E%3Cpath d='M7 15.5L16 8l9 7.5M10 14.5V23a1 1 0 001 1h3.5v-5a1 1 0 011-1h1a1 1 0 011 1v5H21a1 1 0 001-1v-8.5' stroke='white' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round' fill='none'/%3E%3C/svg%3E">

        <!-- Font Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="bg-slate-900 text-slate-800 antialiased selection:bg-indigo-100 selection:text-indigo-700">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10 relative overflow-hidden">
            <!-- Aksen Background Gradient -->
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/25 via-slate-900 to-violet-600/20 pointer-events-none"></div>
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-violet-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Logo Brand KosKu -->
            <div class="relative z-10 mb-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white shadow-lg shadow-indigo-900/50 group-hover:scale-105 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V20.25A.75.75 0 006 21h4.5v-5.25a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75V21H18a.75.75 0 00.75-.75V9.75" />
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-white">Kos<span class="text-indigo-400">Ku</span></span>
                </a>
            </div>

            <!-- Card Form -->
            <div class="relative z-10 w-full sm:max-w-md px-7 py-8 bg-white shadow-2xl shadow-slate-950/50 rounded-2xl border border-slate-100">
                {{ $slot }}
            </div>

            <!-- Link Kembali -->
            <div class="relative z-10 mt-6">
                <a href="{{ route('home') }}" class="text-xs font-medium text-slate-400 hover:text-white transition">
                    &larr; Kembali ke Katalog Kamar
                </a>
            </div>
        </div>
    </body>
</html>