<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Penghuni — KosKu</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234f46e5'/%3E%3Cpath d='M7 15.5L16 8l9 7.5M10 14.5V23a1 1 0 001 1h3.5v-5a1 1 0 011-1h1a1 1 0 011 1v5H21a1 1 0 001-1v-8.5' stroke='white' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round' fill='none'/%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-5 py-4 flex justify-between items-center">
            <span class="text-xl font-extrabold text-slate-900">Kos<span class="text-indigo-600">Ku</span> <span class="text-xs font-medium text-slate-400 ml-1">Portal Penghuni</span></span>
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-slate-600">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-5 py-10 space-y-6">
        <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-2xl p-6 text-white shadow-md">
            <h1 class="text-xl font-extrabold">Selamat datang, {{ Auth::user()->name }}!</h1>
            <p class="text-indigo-100 text-sm mt-1">Ini adalah halaman khusus penghuni / calon penyewa. Kamu tidak dapat mengakses panel admin pemilik kos.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-4">Kamar Tersedia Saat Ini</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse ($rooms as $room)
                    <div class="border border-slate-200 rounded-xl p-4 flex justify-between items-center">
                        <div>
                            <p class="font-bold text-slate-900">Kamar {{ $room->room_number }} ({{ $room->type }})</p>
                            <p class="text-sm text-indigo-600 font-semibold">Rp {{ number_format($room->price, 0, ',', '.') }}/bulan</p>
                        </div>
                        <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya ' . Auth::user()->name . ' tertarik dengan kamar ' . $room->room_number) }}" target="_blank"
                           class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-emerald-700">
                            Chat WA
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 col-span-full">Saat ini semua kamar sedang penuh.</p>
                @endforelse
            </div>
        </div>
    </main>
</body>
</html>