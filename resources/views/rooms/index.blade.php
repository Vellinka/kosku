<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between gap-4 w-full">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Kamar
        </h2>
        <a href="{{ route('rooms.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 shrink-0">
            + Tambah Kamar
        </a>
    </div>
</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="p-3">No. Kamar</th>
                            <th class="p-3">Tipe</th>
                            <th class="p-3">Harga / Bulan</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rooms as $room)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-semibold">{{ $room->room_number }}</td>
                                <td class="p-3">{{ $room->type }}</td>
                                <td class="p-3">Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $room->status == 'kosong' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($room->status) }}
                                    </span>
                                </td>
                                <td class="p-3 text-right space-x-2">
                                    <a href="{{ route('rooms.edit', $room) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                                    <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus kamar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">Belum ada data kamar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>