<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kamar Baru</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
                        <input type="text" name="room_number" value="{{ old('room_number') }}" placeholder="Contoh: A01" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('room_number') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipe Kamar</label>
                        <input type="text" name="type" value="{{ old('type', 'Standard') }}" placeholder="Contoh: Standard / AC / VIP" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga per Bulan (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}" placeholder="Contoh: 850000" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('price') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            <option value="kosong" {{ old('status') == 'kosong' ? 'selected' : '' }}>Kosong</option>
                            <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                        </select>
                        @error('status') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keterangan / Fasilitas (Opsional)</label>
                        <textarea name="description" rows="3" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('description') }}</textarea>
                        @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Upload Minimal 1 - Maksimal 5 Foto -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Foto Kamar & Fasilitas <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="images[]" multiple required accept="image/jpeg,image/png,image/webp"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="text-xs text-gray-400 mt-1">Wajib minimal 1 foto, maksimal 5 foto (JPG/PNG/WebP, maks 2MB per foto). Foto pertama otomatis jadi cover.</p>
                        @error('images') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        @error('images.*') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end space-x-2 pt-2">
                        <a href="{{ route('rooms.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Simpan Kamar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>