<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Kos - {{ $setting->kos_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Leaflet.js CSS (Gratis, tanpa API key) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="max-w-3xl mx-auto py-10 px-4 sm:px-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Pengaturan Kos</h1>
                <p class="text-sm text-slate-500">Ubah nama kos, nomor WhatsApp, dan titik lokasi di peta.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                ← Kembali ke Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kos</label>
                <input type="text" name="kos_name" value="{{ old('kos_name', $setting->kos_name) }}" required
                    class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                @error('kos_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp Admin</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}"
                    placeholder="Contoh: 081234567890"
                    class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                <p class="text-xs text-slate-400 mt-1">Otomatis dikonversi ke format 62... untuk link tombol WhatsApp.</p>
                @error('whatsapp_number') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="2"
                    class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Jl. Contoh No. 123, Bogor">{{ old('address', $setting->address) }}</textarea>
            </div>

            <!-- Peta Interaktif -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Titik Lokasi Kos (Klik atau Geser Pin)</label>
                <div id="map" class="w-full h-72 rounded-xl border border-slate-300 z-0"></div>
                <div class="grid grid-cols-2 gap-4 mt-3">
                    <div>
                        <label class="block text-xs text-slate-500">Latitude</label>
                        <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $setting->latitude ?? '-6.597147') }}" readonly
                            class="w-full mt-1 rounded-lg bg-slate-100 border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500">Longitude</label>
                        <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $setting->longitude ?? '106.806039') }}" readonly
                            class="w-full mt-1 rounded-lg bg-slate-100 border-slate-200 text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow-sm transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- Leaflet.js Script -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');

        const startLat = parseFloat(latInput.value) || -6.597147;
        const startLng = parseFloat(lngInput.value) || 106.806039;

        const map = L.map('map').setView([startLat, startLng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);

        function updateInputs(lat, lng) {
            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);
        }

        // Geser pin
        marker.on('dragend', function () {
            const pos = marker.getLatLng();
            updateInputs(pos.lat, pos.lng);
        });

        // Klik di peta
        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });
    </script>
</body>
</html>