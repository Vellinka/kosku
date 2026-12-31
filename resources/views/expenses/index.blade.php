<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catatan Pengeluaran</h2>
            <form method="GET" action="{{ route('expenses.index') }}" class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Bulan:</label>
                <input type="month" name="month_year" value="{{ $monthYear }}" onchange="this.form.submit()" class="rounded-md border-gray-300 text-sm">
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Tambah Pengeluaran -->
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="font-semibold text-gray-800 mb-4">+ Catat Pengeluaran Baru</h3>
                <form action="{{ route('expenses.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <input type="text" name="title" placeholder="Contoh: Token listrik / Sampah / Perbaikan kran" class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nominal (Rp)</label>
                        <input type="number" name="amount" placeholder="100000" class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                        <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                    </div>
                    <div class="md:col-span-4 flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                            Simpan Pengeluaran
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Pengeluaran -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-800">Daftar Pengeluaran ({{ $monthYear }})</h3>
                    <span class="text-sm font-bold text-red-600">
                        Total: Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </span>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-sm">
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Keterangan</th>
                            <th class="p-3">Nominal</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr class="border-b hover:bg-gray-50 text-sm">
                                <td class="p-3">{{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}</td>
                                <td class="p-3">{{ $expense->title }}</td>
                                <td class="p-3 font-semibold text-red-600">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                                <td class="p-3 text-right">
                                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-gray-500 text-sm">
                                    Belum ada pengeluaran di bulan {{ $monthYear }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>