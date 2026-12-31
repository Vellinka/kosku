<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Penghuni: {{ $tenant->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('tenants.update', $tenant) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kamar</label>
                        <select name="room_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" {{ $tenant->room_id == $room->id ? 'selected' : '' }}>
                                    {{ $room->room_number }} - {{ $room->type }} (Rp {{ number_format($room->price, 0, ',', '.') }}/bln)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $tenant->name }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">No. WhatsApp</label>
                        <input type="text" name="phone" value="{{ $tenant->phone }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Masuk</label>
                        <input type="date" name="check_in_date" value="{{ $tenant->check_in_date }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div class="flex justify-end space-x-2 pt-2">
                        <a href="{{ route('tenants.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg text-sm">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Update Penghuni</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>