<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kamar {{ $room->room_number }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('rooms.update', $room) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
                        <input type="text" name="room_number" value="{{ $room->room_number }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipe Kamar</label>
                        <input type="text" name="type" value="{{ $room->type }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga per Bulan (Rp)</label>
                        <input type="number" name="price" value="{{ $room->price }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                            <option value="kosong" {{ $room->status == 'kosong' ? 'selected' : '' }}>Kosong</option>
                            <option value="terisi" {{ $room->status == 'terisi' ? 'selected' : '' }}>Terisi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keterangan / Fasilitas (Opsional)</label>
                        <textarea name="description" rows="3" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ $room->description }}</textarea>
                    </div>
                    <div class="flex justify-end space-x-2 pt-2">
                        <a href="{{ route('rooms.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Update Kamar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>