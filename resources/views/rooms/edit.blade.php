<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kamar {{ $room->room_number }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
                        <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('room_number') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipe Kamar</label>
                        <input type="text" name="type" value="{{ old('type', $room->type) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga per Bulan (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $room->price) }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('price') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            <option value="kosong" {{ old('status', $room->status) == 'kosong' ? 'selected' : '' }}>Kosong</option>
                            <option value="terisi" {{ old('status', $room->status) == 'terisi' ? 'selected' : '' }}>Terisi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keterangan / Fasilitas (Opsional)</label>
                        <textarea name="description" rows="3" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $room->description) }}</textarea>
                    </div>

                    <!-- Tambah Foto Kamar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Tambah Foto Kamar & Fasilitas (Total maks. 5 foto, saat ini {{ $room->images->count() }}/5)
                        </label>
                        @if($room->images->count() < 5)
                            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-gray-400 mt-1">Sisa slot: {{ 5 - $room->images->count() }} foto lagi (JPG/PNG/WebP, maks 2MB per foto).</p>
                        @else
                            <p class="text-xs text-amber-600 bg-amber-50 border border-amber-200 rounded-md px-3 py-2">
                                Sudah mencapai batas maksimal 5 foto. Hapus salah satu foto di bawah jika ingin mengganti.
                            </p>
                        @endif
                        @error('images') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        @error('images.*') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end space-x-2 pt-2">
                        <a href="{{ route('rooms.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Update Kamar</button>
                    </div>
                </form>
            </div>

            <!-- Preview & Hapus Foto yang Sudah Ada (Dipisah agar tidak nested <form>) -->
            @if($room->images->count())
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Foto Saat Ini ({{ $room->images->count() }}/5)</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                        @foreach($room->images as $img)
                            <div class="relative rounded-lg overflow-hidden border border-gray-200">
                                <img src="{{ $img->image_path }}" alt="Foto Kamar" class="w-full h-24 object-cover">
                                @if($img->is_cover)
                                    <span class="absolute bottom-1 left-1 bg-black/60 text-white text-[10px] px-1.5 py-0.5 rounded">Cover</span>
                                @endif
                                <form action="{{ route('admin.rooms.images.destroy', $img) }}" method="POST"
                                    class="absolute top-1 right-1" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white rounded-full w-6 h-6 text-xs flex items-center justify-center shadow hover:bg-red-700">
                                        ✕
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>