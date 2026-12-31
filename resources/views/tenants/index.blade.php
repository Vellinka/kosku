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
                            <th class="p-3">Kamar</th>
                            <th class="p-3">Nama Penghuni</th>
                            <th class="p-3">No. WhatsApp</th>
                            <th class="p-3">Tanggal Masuk</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tenants as $tenant)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-semibold">{{ $tenant->room->room_number }}</td>
                                <td class="p-3">{{ $tenant->name }}</td>
                                <td class="p-3">
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', $tenant->phone) }}" target="_blank" class="text-green-600 hover:underline">
                                        {{ $tenant->phone }}
                                    </a>
                                </td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($tenant->check_in_date)->format('d M Y') }}</td>
                                <td class="p-3 text-right space-x-2">
                                    <a href="{{ route('tenants.edit', $tenant) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                                    <form action="{{ route('tenants.destroy', $tenant) }}" method="POST" class="inline" onsubmit="return confirm('Yakin penghuni ini check-out/dihapus? Kamar akan otomatis kosong.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-sm">Check-out / Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">Belum ada data penghuni.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>