<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tagihan & Pembayaran</h2>
            
            <form action="{{ route('payments.generate') }}" method="POST" class="flex items-center gap-2">
                @csrf
                <input type="hidden" name="month_year" value="{{ $monthYear }}">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                    + Generate Tagihan Bulan Ini
                </button>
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

            <!-- Filter Bulan & Ringkasan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-lg shadow-sm">
                    <form method="GET" action="{{ route('payments.index') }}" class="flex items-center gap-2">
                        <label class="text-sm font-medium text-gray-700">Bulan:</label>
                        <input type="month" name="month_year" value="{{ $monthYear }}" onchange="this.form.submit()" class="rounded-md border-gray-300 text-sm">
                    </form>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">Total Lunas ({{ $monthYear }})</p>
                    <p class="text-xl font-bold text-green-600">Rp {{ number_format($totalLunas, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-red-500">
                    <p class="text-sm text-gray-500">Belum Dibayar ({{ $monthYear }})</p>
                    <p class="text-xl font-bold text-red-600">Rp {{ number_format($totalBelum, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Tabel Tagihan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="p-3">Kamar</th>
                            <th class="p-3">Penghuni</th>
                            <th class="p-3">Nominal</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            @php
                                $waPhone = preg_replace('/^0/', '62', $payment->tenant->phone);
                                $nominal = number_format($payment->amount, 0, ',', '.');
                                $pesan = $payment->status == 'lunas'
                                    ? "Halo {$payment->tenant->name}, terima kasih pembayaran kos kamar {$payment->tenant->room->room_number} bulan {$payment->month_year} sebesar Rp {$nominal} sudah kami terima (LUNAS)."
                                    : "Halo {$payment->tenant->name}, mengingatkan tagihan kos kamar {$payment->tenant->room->room_number} bulan {$payment->month_year} sebesar Rp {$nominal}. Mohon segera dilakukan pembayaran ya. Terima kasih!";
                            @endphp
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-semibold">{{ $payment->tenant->room->room_number }}</td>
                                <td class="p-3">{{ $payment->tenant->name }}</td>
                                <td class="p-3">Rp {{ $nominal }}</td>
                                <td class="p-3">
                                    @if ($payment->status == 'lunas')
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">Lunas</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-medium">Belum Bayar</span>
                                    @endif
                                </td>
                                <td class="p-3 text-right space-x-2">
                                    @if ($payment->status == 'belum_bayar')
                                        <form action="{{ route('payments.pay', $payment) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
                                                Tandai Lunas
                                            </button>
                                        </form>
                                    @endif
                                    <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode($pesan) }}" target="_blank" class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded text-xs hover:bg-emerald-200">
                                        Kirim WA
                                    </a>
                                    <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tagihan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">
                                    Belum ada tagihan di bulan {{ $monthYear }}. Klik tombol <strong>+ Generate Tagihan Bulan Ini</strong> di kanan atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>