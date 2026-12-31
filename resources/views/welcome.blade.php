@php
    $setting = \App\Models\Setting::current();
    $kosName = $setting->kos_name ?: 'KosKu';
    $waNumber = $setting->whatsapp_number ?: '6281234567890';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kosName }} — Hunian Nyaman & Modern</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234f46e5'/%3E%3Cpath d='M7 15.5L16 8l9 7.5M10 14.5V23a1 1 0 001 1h3.5v-5a1 1 0 011-1h1a1 1 0 011 1v5H21a1 1 0 001-1v-8.5' stroke='white' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round' fill='none'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($setting->latitude && $setting->longitude)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endif
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-indigo-100 selection:text-indigo-700">

    <!-- Navbar Glassmorphism -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-5 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 flex items-center justify-center text-white shadow-sm shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5.25 9.75V20.25A.75.75 0 006 21h4.5v-5.25a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75V21H18a.75.75 0 00.75-.75V9.75" />
                    </svg>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">{{ $kosName }}</span>
            </a>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('client.dashboard') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700 shadow-sm shadow-indigo-200 transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 px-3 py-2 rounded-lg transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-indigo-700 shadow-sm shadow-indigo-200 transition">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative overflow-hidden bg-slate-900 text-white">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/30 via-slate-900 to-violet-600/20"></div>
        <div class="relative max-w-6xl mx-auto px-5 py-20 md:py-24 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-medium text-indigo-200 mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Update Ketersediaan Real-Time
            </span>
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-tight max-w-3xl mx-auto mb-5">
                Temukan Kamar Kos yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-violet-300">Nyaman & Strategis</span>
            </h1>
            <p class="text-slate-300 max-w-xl mx-auto text-sm md:text-base leading-relaxed mb-8">
                Cek langsung kamar yang masih tersedia di {{ $kosName }}, harga transparan tanpa biaya tersembunyi, dan terhubung langsung ke pemilik lewat WhatsApp.
            </p>
            <a href="#katalog" class="inline-flex items-center gap-2 bg-white text-slate-900 px-6 py-3 rounded-xl text-sm font-bold hover:bg-indigo-50 transition shadow-lg">
                Lihat Kamar Tersedia
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Keunggulan Singkat -->
    <section class="max-w-6xl mx-auto px-5 -mt-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Status Akurat</h3>
                    <p class="text-xs text-slate-500">Hanya menampilkan kamar kosong</p>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Harga Transparan</h3>
                    <p class="text-xs text-slate-500">Tarif bulanan jelas sejak awal</p>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Respon Cepat</h3>
                    <p class="text-xs text-slate-500">Langsung chat WA dengan pemilik</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Kamar Kosong -->
    <main id="katalog" class="max-w-6xl mx-auto px-5 py-16">
        <div class="flex flex-wrap justify-between items-end gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">Kamar Tersedia</h2>
                <p class="text-sm text-slate-500 mt-1">Pilih kamar yang sesuai dengan kebutuhan dan budget kamu.</p>
            </div>
            <span class="px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200/60">
                {{ $rooms->count() }} Kamar Siap Huni
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($rooms as $room)
                @php
                    $coverImage = $room->images->where('is_cover', true)->first() ?? $room->images->first();
                    $pesan = "Halo, saya tertarik dengan kamar kos nomor {$room->room_number} ({$room->type}) di {$kosName} harga Rp " . number_format($room->price, 0, ',', '.') . "/bulan. Apakah masih tersedia?";
                @endphp
                <div class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden flex flex-col justify-between hover:shadow-xl hover:shadow-slate-200/60 hover:-translate-y-1 transition-all duration-300">
                    <!-- Foto / Placeholder Visual Kamar -->
                    <div class="h-44 bg-gradient-to-br from-slate-100 to-indigo-50 relative flex items-center justify-center border-b border-slate-100 overflow-hidden">
                        @if($coverImage)
                            <img src="{{ $coverImage->image_path }}" alt="Kamar {{ $room->room_number }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="text-center">
                                <span class="text-4xl font-extrabold text-indigo-200 group-hover:text-indigo-300 transition">{{ $room->room_number }}</span>
                                <p class="text-[11px] font-semibold uppercase tracking-widest text-slate-400 mt-1">{{ $room->type }}</p>
                            </div>
                        @endif

                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-white/90 text-indigo-700 shadow-sm">
                            {{ $room->type }}
                        </span>
                        <span class="absolute top-3.5 right-3.5 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-emerald-500 text-white shadow-sm">
                            Tersedia
                        </span>
                        @if($room->images->count() > 1)
                            <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 text-[10px] font-semibold rounded-md bg-black/60 text-white">
                                {{ $room->images->count() }} Foto
                            </span>
                        @endif
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900">Kamar {{ $room->room_number }}</h3>
                            <div class="flex items-baseline gap-1 mt-1.5 mb-4">
                                <span class="text-2xl font-extrabold text-indigo-600">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                <span class="text-xs font-medium text-slate-400">/ bulan</span>
                            </div>
                            <p class="text-sm text-slate-600 leading-relaxed mb-6">
                                {{ $room->description ?: 'Kamar bersih, pencahayaan baik, lingkungan tenang dan aman untuk istirahat.' }}
                            </p>
                        </div>

                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($pesan) }}" target="_blank"
                           class="flex items-center justify-center gap-2 w-full bg-slate-900 text-white py-3 rounded-xl text-sm font-bold hover:bg-emerald-600 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.8 14.21c-.24.68-1.42 1.3-1.95 1.38-.5.07-1.13.1-1.82-.12-.42-.13-.96-.31-1.65-.61-2.91-1.26-4.81-4.2-4.96-4.39-.14-.19-1.18-1.57-1.18-2.99 0-1.42.74-2.12 1.01-2.41.26-.29.58-.36.77-.36.19 0 .38 0 .55.01.18.01.42-.07.65.5.24.58.82 2 .89 2.14.07.14.12.31.02.5-.1.19-.14.31-.29.48-.14.17-.3.38-.43.51-.14.14-.29.3-.12.59.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.42.29.14.46.12.62-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.26.1 1.68.79 1.97.94.29.14.48.22.55.34.07.12.07.69-.17 1.37z"/></svg>
                            Tanya via WhatsApp
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-12 rounded-2xl border border-dashed border-slate-300 text-center">
                    <p class="text-slate-700 font-bold text-base">Semua kamar sedang terisi penuh</p>
                    <p class="text-slate-500 text-sm mt-1">Silakan cek kembali beberapa hari ke depan.</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Lokasi Kos (Otomatis muncul jika titik koordinat sudah diatur di Admin) -->
    @if($setting->latitude && $setting->longitude)
        <section class="max-w-6xl mx-auto px-5 pb-16">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Lokasi {{ $kosName }}</h2>
                        @if($setting->address)
                            <p class="text-sm text-slate-500 mt-0.5">{{ $setting->address }}</p>
                        @endif
                    </div>
                    <a href="https://www.google.com/maps?q={{ $setting->latitude }},{{ $setting->longitude }}" target="_blank"
                       class="text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3.5 py-2 rounded-lg transition">
                        Buka di Google Maps →
                    </a>
                </div>
                <div id="public-map" class="w-full h-72 rounded-xl border border-slate-200 z-0"></div>
            </div>
        </section>
    @endif

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-8 text-center">
        <p class="text-sm font-bold text-slate-800">{{ $kosName }}</p>
        @if($setting->address)
            <p class="text-xs text-slate-500 mt-1">{{ $setting->address }}</p>
        @endif
        <p class="text-xs text-slate-400 mt-1">&copy; {{ date('Y') }} {{ $kosName }}. Semua hak dilindungi.</p>
    </footer>

    @if($setting->latitude && $setting->longitude)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const lat = {{ $setting->latitude }};
            const lng = {{ $setting->longitude }};
            const publicMap = L.map('public-map').setView([lat, lng], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(publicMap);
            L.marker([lat, lng]).addTo(publicMap)
                .bindPopup("<b>{{ addslashes($kosName) }}</b>")
                .openPopup();
        </script>
    @endif

</body>
</html>